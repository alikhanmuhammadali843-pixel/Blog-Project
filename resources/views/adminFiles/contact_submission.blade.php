<x-app-layout>
<div class="w-full min-h-screen space-y-6 px-4 md:px-6 py-6 font-sans antialiased text-neutral-800 max-w-4xl mx-auto">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3">
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="pb-5 border-b border-neutral-200">
        <h1 class="text-xl font-semibold text-neutral-900">Contact Submissions</h1>
        <p class="text-sm text-neutral-500">Manage and review incoming messages.</p>
    </div>

    {{-- CARD GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($contacts as $contact)
        <div class="bg-white p-5 rounded-xl border border-neutral-200 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-semibold text-neutral-900" id="name-{{ $contact->id }}">{{ $contact->name }}</h3>
                    <p class="text-sm text-neutral-500" id="email-{{ $contact->id }}">{{ $contact->email }}</p>
                </div>
                <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $contact->source == 'article_page' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $contact->source ?? 'General' }}
                </span>
            </div>

            <div class="bg-neutral-50 p-3 rounded-lg mb-4 max-h-32 overflow-y-auto text-sm text-neutral-600 italic" id="msg-{{ $contact->id }}">
                "{{ $contact->message }}"
            </div>
            
            <div class="flex justify-between items-center pt-3 border-t border-neutral-100">
                <span class="text-[11px] text-neutral-400 font-medium" id="date-{{ $contact->id }}">
                    {{ $contact->created_at->format('d M Y, h:i A') }}
                </span>
                
                <div class="flex gap-2">
                    <button onclick="copyToClipboard('name-{{ $contact->id }}', 'email-{{ $contact->id }}', 'msg-{{ $contact->id }}', this)" 
                            class="text-[11px] text-neutral-500 hover:text-neutral-900 font-medium bg-neutral-100 px-3 py-1 rounded-md transition-all">
                        Copy Data
                    </button>
                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Delete this?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[11px] font-medium text-red-600 hover:text-red-800 bg-red-50 px-3 py-1 rounded-md border border-red-100">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <div class="col-span-full py-12 text-center text-neutral-400">No submissions found.</div>
        @endforelse
    </div>
</div>

<script>
function copyToClipboard(nameId, emailId, msgId, btn) {
    const text = `Name: ${document.getElementById(nameId).innerText}\nEmail: ${document.getElementById(emailId).innerText}\nMessage: ${document.getElementById(msgId).innerText}`;
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btn.innerText;
        btn.innerText = 'Copied!';
        btn.classList.add('text-emerald-600', 'bg-emerald-50');
        setTimeout(() => {
            btn.innerText = originalText;
            btn.classList.remove('text-emerald-600', 'bg-emerald-50');
        }, 1500);
    });
}
</script>
</x-app-layout>