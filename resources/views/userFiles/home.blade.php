<x-layout.layout-files>

    <style>
        /* Mobile responsive adjustments */
        @media (max-width: 600px) {
            .article-wrapper { flex-direction: column-reverse !important; gap: 16px !important; }
            .image-container { width: 100% !important; height: auto !important; aspect-ratio: 16/9; }
            section { padding: 32px 16px !important; }
            .content-text { font-size: 15px !important; }
        }
    </style>

    <section
        style="box-sizing: border-box; width: 100%; height: 100dvh; margin: 0; padding: 56px 48px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #ffffff; color: #1a1a1a; overflow-y: auto; scroll-behavior: smooth; -webkit-overflow-scrolling: touch; display: flex; flex-direction: column; align-items: center;">

        <!-- Wrapper for consistent width control -->
        <div style="width: 100%; max-width: 900px; box-sizing: border-box;">

            <header
                style="margin-bottom: 48px; border-bottom: 1px solid #f2f2f2; padding-bottom: 32px; width: 100%; text-align: left;">
                <h1
                    style="font-family: 'Charter', Georgia, Cambria, 'Times New Roman', Times, serif; font-size: 36px; font-weight: 700; color: #1a1a1a; margin: 0 0 10px 0; letter-spacing: -0.04em;">
                    Tech Exposure Hub</h1>
                <p style="font-size: 16px; color: #6b6b6b; margin: 0; line-height: 1.4; font-weight: 400;">An editorial
                    space for deep technical insights and architecture design.</p>
            </header>

            <div style="display: flex; flex-direction: column; gap: 48px; padding-bottom: 120px; width: 100%;">

                @if ($blog->isnotEmpty())

                    @foreach ($blog as $item)
                        <article
                            style="display: flex; flex-direction: column; gap: 16px; padding-bottom: 32px; border-bottom: 1px solid #f2f2f2; background-color: #ffffff; width: 100%; min-width: 0;">

                            <div style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: #292929;">
                                <div
                                    style="width: 24px; height: 24px; border-radius: 50%; background-color: #a8a8a8; flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #ffffff; font-size: 10px;">
                                    {{ strtoupper(substr($item->author_name, 0, 2)) }}
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="font-weight: 500; color: #292929;">{{ $item->author_name }}</span>
                                    <span style="color: #757575;">&middot;</span>
                                    <span style="color: #757575; font-size: 13px;">{{ $item->category }}</span>
                                </div>
                            </div>

                            <div class="article-wrapper"
                                style="display: flex; gap: 48px; align-items: flex-start; justify-content: space-between; width: 100%; min-width: 0;">

                                <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 8px;">
                                    <h2
                                        style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 22px; font-weight: 700; line-height: 1.28; margin: 0; color: #1a1a1a; letter-spacing: -0.015em; word-break: break-word;">
                                        <a href="{{ route('blog.show', $item->slug) }}" style="text-decoration: none; color: inherit;">
                                            {{ $item->blog_title }}
                                        </a>
                                    </h2>

                                    <p class="content-text"
                                        style="font-family: 'Charter', Georgia, Cambria, 'Times New Roman', Times, serif; font-size: 16px; line-height: 1.6; color: #292929; margin: 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; overflow-wrap: break-word;">
                                        {{ $item->blog_content }}
                                    </p>

                                    <div style="margin-top: 8px;">
                                        <a href="{{ route('blog.show', $item->slug) }}"
                                            style="display: inline-flex; align-items: center; gap: 4px; font-size: 14px; font-weight: 500; color: #1a8917; text-decoration: none;">
                                            <span>Read more</span>
                                        </a>
                                    </div>
                                </div>


                                <div class="image-container"
                                    style="width: 160px; height: 112px; flex-shrink: 0; overflow: hidden; background-color: #f2f2f2; border-radius: 2px;">

                                    @if ($item->blog_image)
                                        <img src="{{ asset('storage/blogImages/' . $item->blog_image) }}"
                                            alt="{{ $item->blog_title }}" width="160" height="112" loading="lazy"
                                            style="width: 100%; height: 100%; object-fit: cover; display: block;" />
                                    @else
                                        <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=400&q=80"
                                            alt="default image" width="160" height="112" loading="lazy"
                                            style="width: 100%; height: 100%; object-fit: cover; display: block;" />
                                    @endif

                                </div>

                            </div>

                            <div
                                style="display: flex; align-items: center; justify-content: space-between; margin-top: 12px; font-size: 13px; color: #757575;">
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <span
                                        style="background-color: #f2f2f2; padding: 2px 8px; border-radius: 100px; color: #292929; font-size: 12px; font-weight: 500;">Tech
                                        Exposure</span>
                                    <span>5 min read</span>
                                    <span>&middot;</span>
                                    <time>{{ $item->created_at->format('M j, Y') }}</time>
                                </div>
                            </div>

                        </article>
                    @endforeach
                @else
                    <p style="text-align: center; color: #757575;">No articles found.</p>
                @endif

            </div>
        </div>
    </section>

</x-layout.layout-files>