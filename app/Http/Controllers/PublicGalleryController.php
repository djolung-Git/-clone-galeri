<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Event;
use App\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PublicGalleryController extends Controller
{
    public function index(): View
    {
        if (request()->route()?->getName() === 'home') {
            return $this->landing();
        }

        $events = Event::query()
            ->where('visibility', 'public')
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('albums', function (Builder $query): void {
                $query->whereIn('status', ['open', 'closed'])
                    ->whereHas('media', fn (Builder $media) => $this->publishedMedia($media));
            })
            ->with([
                'albums' => function ($query): void {
                    $query->whereIn('status', ['open', 'closed'])
                        ->whereHas('media', fn (Builder $media) => $this->publishedMedia($media))
                        ->withCount([
                            'media as public_media_count' => fn (Builder $media) => $this->publishedMedia($media),
                        ])
                        ->with([
                            'media' => function ($media): void {
                                $media->reorder()
                                    ->where('media_type', 'image')
                                    ->where('processing_status', 'ready')
                                    ->where('moderation_status', 'approved')
                                    ->where('publication_status', 'published')
                                    ->orderByDesc('published_at')
                                    ->orderByDesc('created_at')
                                    ->limit(1);
                            },
                        ]);
                },
            ])
            ->orderByRaw('starts_at IS NULL')
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('public-gallery.index', compact('events'));
    }

    private function landing(): View
    {
        $featuredAlbums = Album::query()
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('event', fn (Builder $q) => $q->where('visibility', 'public')->whereIn('status', ['open', 'closed']))
            ->whereHas('media', function (Builder $media): void {
                $media->where('media_type', 'image');
                $this->publishedMedia($media);
            })
            ->with([
                'event:id,public_id,title,starts_at',
                'media' => function ($media): void {
                    $media->reorder()
                        ->where('media_type', 'image')
                        ->where('processing_status', 'ready')
                        ->where('moderation_status', 'approved')
                        ->where('publication_status', 'published')
                        ->orderByDesc('published_at')
                        ->orderByDesc('created_at')
                        ->limit(1);
                },
            ])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentEvents = Event::query()
            ->where('visibility', 'public')
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('albums', function (Builder $query): void {
                $query->whereIn('status', ['open', 'closed'])
                    ->whereHas('media', fn (Builder $media) => $this->publishedMedia($media));
            })
            ->with([
                'albums' => function ($query): void {
                    $query->whereIn('status', ['open', 'closed'])
                        ->whereHas('media', fn (Builder $media) => $this->publishedMedia($media))
                        ->withCount([
                            'media as public_media_count' => fn (Builder $media) => $this->publishedMedia($media),
                        ])
                        ->with([
                            'media' => function ($media): void {
                                $media->reorder()
                                    ->where('media_type', 'image')
                                    ->where('processing_status', 'ready')
                                    ->where('moderation_status', 'approved')
                                    ->where('publication_status', 'published')
                                    ->orderByDesc('published_at')
                                    ->orderByDesc('created_at')
                                    ->limit(1);
                            },
                        ]);
                },
            ])
            ->orderByDesc('starts_at')
            ->limit(6)
            ->get();

        return view('landing', compact('featuredAlbums', 'recentEvents'));
    }

    public function event(Event $event): View
    {
        $this->assertPublicEvent($event);

        $albums = $event->albums()
            ->whereIn('status', ['open', 'closed'])
            ->whereHas('media', fn (Builder $media) => $this->publishedMedia($media))
            ->withCount([
                'media as public_media_count' => fn (Builder $media) => $this->publishedMedia($media),
            ])
            ->with([
                'media' => function ($media): void {
                    $media->reorder()
                        ->where('media_type', 'image')
                        ->where('processing_status', 'ready')
                        ->where('moderation_status', 'approved')
                        ->where('publication_status', 'published')
                        ->orderByDesc('published_at')
                        ->orderByDesc('created_at')
                        ->limit(1);
                },
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('public-gallery.event', compact('event', 'albums'));
    }

    public function album(Event $event, Album $album): View
    {
        $this->assertPublicEvent($event);
        $this->assertPublicAlbum($event, $album);

        $searchValue = request()->query('q');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 100) : '';

        $type = request()->query('type', 'all');
        if (! in_array($type, ['all', 'image', 'video'], true)) {
            $type = 'all';
        }

        $sort = request()->query('sort', 'newest');
        if (! in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        $mediaQuery = $album->media()
            ->where('processing_status', 'ready')
            ->where('moderation_status', 'approved')
            ->where('publication_status', 'published');

        if ($search !== '') {
            $searchTerm = mb_strtolower($search);
            $mediaQuery->where(function (Builder $query) use ($searchTerm): void {
                $pattern = '%'.$searchTerm.'%';
                $query->whereRaw("LOWER(COALESCE(title, '')) LIKE ?", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(caption, '')) LIKE ?", [$pattern]);
            });
        }

        if ($type !== 'all') {
            $mediaQuery->where('media_type', $type);
        }

        if ($sort === 'oldest') {
            $mediaQuery->orderBy('published_at')->orderBy('created_at');
        } else {
            $mediaQuery->orderByDesc('published_at')->orderByDesc('created_at');
        }

        $mediaItems = $mediaQuery->paginate(48)->withQueryString();

        return view('public-gallery.album', compact(
            'event',
            'album',
            'mediaItems',
            'search',
            'type',
            'sort',
        ));
    }

    public function file(
        Event $event,
        Album $album,
        Media $media,
        string $variant
    ): BinaryFileResponse {
        $this->assertPublicEvent($event);
        $this->assertPublicAlbum($event, $album);

        abort_unless(
            (int) $media->album_id === (int) $album->getKey()
            && $media->processing_status === 'ready'
            && $media->moderation_status === 'approved'
            && $media->publication_status === 'published',
            404
        );

        $file = match ($variant) {
            'web' => [
                'disk' => $media->web_disk,
                'path' => $media->web_path,
                'mime' => $media->web_mime_type,
            ],
            'thumbnail' => [
                'disk' => $media->thumbnail_disk,
                'path' => $media->thumbnail_path,
                'mime' => 'image/webp',
            ],
            'poster' => [
                'disk' => $media->poster_disk,
                'path' => $media->poster_path,
                'mime' => 'image/jpeg',
            ],
            default => abort(404),
        };

        abort_unless(
            $file['disk'] === 'local'
            && is_string($file['path'])
            && is_string($file['mime'])
            && str_starts_with(
                $file['path'],
                'media/derived/'.$media->public_id.'/'
            )
            && ! str_contains($file['path'], '..')
            && ! str_contains($file['path'], '\\'),
            404
        );

        if (
            ($variant === 'thumbnail' && $media->media_type !== 'image')
            || ($variant === 'poster' && $media->media_type !== 'video')
        ) {
            abort(404);
        }

        $disk = Storage::disk('local');

        abort_unless($disk->exists($file['path']), 404);

        return response()->file($disk->path($file['path']), [
            'Content-Type' => $file['mime'],
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function assertPublicEvent(Event $event): void
    {
        abort_unless(
            $event->visibility === 'public'
            && in_array($event->status, ['open', 'closed'], true),
            404
        );
    }

    private function assertPublicAlbum(Event $event, Album $album): void
    {
        abort_unless(
            (int) $album->event_id === (int) $event->getKey()
            && in_array($album->status, ['open', 'closed'], true),
            404
        );
    }

    private function publishedMedia(Builder $query): void
    {
        $query->where('processing_status', 'ready')
            ->where('moderation_status', 'approved')
            ->where('publication_status', 'published');
    }
}
