<x-layout.layout-files>
    <div
        style="width: 100%; max-width: 100%; padding: 60px 8%; background-color: #FFFFFF; height: 100vh; overflow-y: scroll; scrollbar-width: auto; scrollbar-color: #ffffff #ffffff; -webkit-overflow-scrolling: touch;">
        <div style="max-width: 1100px; margin: 0 auto;">
            <h1
                style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 42px; font-weight: 700; color: #1A1A1A; line-height: 1.2; margin-bottom: 16px; letter-spacing: -0.03em;">
                Let's Build Something Great Together
            </h1>

            @if (session('success'))
                <div
                    style="margin-bottom: 30px; padding: 16px 20px; background-color: #F0FDF4; border: 1px solid #DCFCE7; border-radius: 8px; font-family: 'Inter', sans-serif; color: #166534; font-size: 14px; font-weight: 500;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <p
                style="font-family: 'Charter', 'Georgia', 'Times New Roman', serif; font-size: 22px; color: #6B6B6B; line-height: 1.5; font-style: italic; margin-bottom: 54px; max-width: 700px;">
                Have an idea or an upcoming project? Choose whichever way suits you best to start the conversation. No
                spam, full security.
            </p>

            <div
                style="display: flex; flex-direction: row; flex-wrap: wrap; gap: 48px; width: 100%; margin-bottom: 60px;">
                <div style="flex: 1.3; min-width: 320px;">
                    <h3
                        style="font-family: 'Inter', sans-serif; font-size: 20px; font-weight: 600; color: #1A1A1A; margin-bottom: 24px; letter-spacing: -0.01em;">
                        Drop a Message Fast
                    </h3>

                    <form action="{{ route('contact.submissions.store') }}" method="POST"
                        style="display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 500px; margin: 0 auto; box-sizing: border-box; padding: 0 20px;">
                        @csrf

                        <input type="hidden" name="source" value="contact_page">

                        <div>
                            <label
                                style="display: block; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #4A4A4A; margin-bottom: 8px;">
                                Name / Company
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="John Carter / ThinkCode"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #EAEAEA; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 14px; color: #1A1A1A; box-sizing: border-box; outline: none;">
                        </div>

                        <div>
                            <label
                                style="display: block; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #4A4A4A; margin-bottom: 8px;">
                                Secure Contact Endpoint
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="john@thinkcode.io"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #EAEAEA; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 14px; color: #1A1A1A; box-sizing: border-box; outline: none;">
                        </div>

                        <div>
                            <label
                                style="display: block; font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500; color: #4A4A4A; margin-bottom: 8px;">
                                Project Parameters & Goals
                            </label>
                            <textarea name="message" rows="6" required placeholder="Hi ThinkCode, I need a custom Laravel application..."
                                style="width: 100%; padding: 12px 14px; border: 1px solid #EAEAEA; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 14px; line-height: 1.6; color: #1A1A1A; box-sizing: border-box; outline: none; resize: vertical;">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                            style="display: inline-block; width: 100%; max-width: 200px; font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 500; color: #FFFFFF; background-color: #1A1A1A; border: none; padding: 12px 28px; border-radius: 40px; cursor: pointer; align-self: center;">
                            Transmit Secure Inquiry
                        </button>
                    </form>
                </div>

                <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 32px;">
                </div>
            </div>
        </div>
    </div>
</x-layout.layout-files>
