<x-layout.layout-files>
    {{-- SEO Meta Tags --}}
    @section('title', $read->blog_title . ' | Tech Exposure Hub')
    @section('meta_description', substr($read->blog_content, 0, 160))
    
    <style>
        /* Mobile par scroll bar visible aur smooth banane ke liye */
        section {
            scrollbar-width: thin;
            scrollbar-color: #d1d1d1 #ffffff;
        }
        section::-webkit-scrollbar { width: 6px; }
        section::-webkit-scrollbar-track { background: #ffffff; }
        section::-webkit-scrollbar-thumb { background-color: #d1d1d1; border-radius: 10px; }

        .main-heading { font-size: 28px !important; line-height: 1.2; }
        .article-content { font-size: 17px !important; }
        .header-logo { font-size: 18px !important; }

        @media (min-width: 600px) {
            .main-heading { font-size: 46px !important; }
            .article-content { font-size: 20px !important; }
            .header-logo { font-size: 20px !important; }
        }
    </style>

    <section
        style="box-sizing: border-box; width: 100%; height: 100dvh; margin: 0; padding: 0; font-family: 'Charter', Georgia, Cambria, serif; background-color: #ffffff; color: #1a1a1a; overflow-y: scroll; -webkit-overflow-scrolling: touch; display: flex; flex-direction: column; align-items: center;">
        
        <header
            style="box-sizing: border-box; width: 100%; padding: 16px 24px; display: flex; justify-content: center; position: sticky; top: 0; z-index: 100; background: #fff; border-bottom: 1px solid #f0f0f0;">
            <div
                style="width: 100%; max-width: 680px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <a href="#" class="header-logo"
                    style="font-size: 20px; font-weight: 700; color: #1a1a1a; text-decoration: none; letter-spacing: -0.02em;">Tech Exposure Hub</a>
                <a href="{{ route('home') }}"
                    style="text-decoration: none; font-size: 13px; color: #757575; border: 1px solid #ccc; padding: 6px 12px; border-radius: 99px; white-space: nowrap;">Back to Feed</a>
            </div>
        </header>

        <main
            style="box-sizing: border-box; width: 100%; max-width: 680px; padding: 0 24px 120px 24px; display: flex; flex-direction: column; gap: 24px; flex-shrink: 0;">

            <div style="width: 100%; margin: 10px 0;">
                @if ($read->blog_image)
                    <img src="{{ asset('storage/blogImages/' . $read->blog_image) }}" alt="{{ $read->blog_title }}"
                        width="1200" height="400" fetchpriority="high" loading="eager"
                        style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block; border-radius: 8px;">
                @else
                    <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=1200&q=80"
                        alt="Tech Exposure Hub Article" width="1200" height="400" fetchpriority="high"
                        loading="eager" decoding="async"
                        style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block; border-radius: 8px;">
                @endif
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                <h1 class="main-heading" style="font-size: 46px; font-weight: 700; line-height: 1.1; margin: 0; letter-spacing: -0.03em;">
                    {{ $read->blog_title }}</h1>

                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                    <div
                        style="width: 40px; height: 40px; border-radius: 50%; background-color: #eee; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0;">
                        {{ strtoupper(substr($read->author_name, 0, 2)) }}
                    </div>
                    <div style="font-size: 14px; color: #757575;">
                        <span style="font-weight: 500; color: #000;">{{ $read->author_name }}</span> &middot;
                        {{ $read->created_at->format('M j, Y') }}
                    </div>
                </div>
            </div>

            <article class="article-content"
                style="font-size: 20px; line-height: 1.6; color: #292929; word-wrap: break-word; overflow-wrap: break-word;">
                <p style="white-space: pre-wrap; margin: 0;">{{ $read->blog_content }}</p>
            </article>

            <div
                style="margin-top: 40px; padding: 24px; border: 1px solid #EAEAEA; border-radius: 12px; background-color: #FAFAFA; position: relative;">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <h3 style="margin: 0; font-size: 18px; font-weight: 600;">Want to read this offline?</h3>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #757575;">Download as PDF</p>
                    </div>
                    <button
                        onclick="document.getElementById('pdfFormContainer').style.display = 'block'; this.style.display = 'none';"
                        style="font-size: 14px; color: #FFFFFF; background-color: #1A1A1A; border: none; padding: 10px 20px; border-radius: 40px; cursor: pointer; width: 100%; max-width: max-content;">
                        Download PDF
                    </button>
                </div>

                <div id="pdfFormContainer"
                    style="display: {{ $errors->any() ? 'block' : 'none' }}; margin-top: 24px; border-top: 1px solid #EAEAEA; padding-top: 24px; position: relative;">
                    <div id="whatsappLockOverlay"
                        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(250, 250, 250, 0.97); backdrop-filter: blur(5px); z-index: 10; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 24px;">
                        <h4 style="margin: 0 0 10px 0;">Unlock Download Form</h4>
                        <div style="display: flex; gap: 10px;">
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                                target="_blank" onclick="handleSocialShareUnlock()"
                                style="padding: 8px 16px; background: #0A66C2; color: #fff; border-radius: 40px; text-decoration: none; font-size: 12px;">LinkedIn</a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode(request()->url()) }}"
                                target="_blank" onclick="handleSocialShareUnlock()"
                                style="padding: 8px 16px; background: #25D366; color: #fff; border-radius: 40px; text-decoration: none; font-size: 12px;">WhatsApp</a>
                        </div>
                    </div>

                    <form action="{{ route('contact.submissions.store') }}" method="POST"
                        style="display: flex; flex-direction: column; gap: 15px;">
                        @csrf
                        <input type="hidden" name="source" value="article_page">
                        <input type="hidden" name="blog_id" value="{{ $read->id }}">
                        <input type="text" name="name" placeholder="Name" required
                            style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; width: 100%;">
                        <input type="email" name="email" placeholder="Email" required
                            style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; width: 100%;">
                        <textarea name="message" rows="3" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; width: 100%;">Requesting PDF for: {{ $read->blog_title }}</textarea>
                        <button type="submit"
                            style="background: #1A1A1A; color: #fff; padding: 10px; border-radius: 40px; border: none; cursor: pointer; width: 100%;">Submit & Download</button>
                    </form>
                </div>
            </div>
        </main>
    </section>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        window.handleSocialShareUnlock = function() {
            setTimeout(function() {
                var overlay = document.getElementById('whatsappLockOverlay');
                if (overlay) {
                    overlay.style.transition = "opacity 0.4s ease";
                    overlay.style.opacity = '0';
                    setTimeout(function() {
                        overlay.style.display = 'none';
                    }, 400);
                }
            }, 800);
        };
    });
    </script>
</x-layout.layout-files>