@extends('layouts.admin')

@section('title', 'Manage FAQ Questions - Admin Dashboard')
@section('page_title', 'FAQ Manager')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Add FAQ Question Form Card -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-circle-plus text-brand-600"></i> Add FAQ Question
        </h3>

        <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Question Title *</label>
                <input type="text" name="question" required placeholder="e.g. What payment methods do you accept?" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Answer Content *</label>
                <textarea name="answer" rows="4" required placeholder="Write detailed answer explanation..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all">
                Publish FAQ Question <i class="fa-solid fa-cloud-arrow-up text-[10px] ml-1"></i>
            </button>
        </form>
    </div>

    <!-- Existing FAQs Cards List -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
        <h3 class="font-black text-slate-900 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
            <span class="flex items-center gap-2"><i class="fa-solid fa-circle-question text-brand-600"></i> Published FAQs ({{ $faqs->count() }})</span>
        </h3>

        <div class="space-y-3">
            @forelse($faqs as $faq)
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <h4 class="font-extrabold text-slate-900 text-sm leading-snug flex items-center gap-2">
                            <span class="text-brand-600 font-mono text-xs">Q.</span> {{ $faq->question }}
                        </h4>
                        
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="openEditFaqModal({{ json_encode($faq) }})" class="bg-amber-50 text-amber-600 hover:bg-amber-100 font-bold px-2.5 py-1 rounded-lg text-xs transition-colors flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <form action="{{ route('admin.faqs.delete', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1 hover:bg-rose-50 rounded-lg transition-colors">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed pl-6 border-l-2 border-brand-300">
                        {{ $faq->answer }}
                    </p>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 font-bold text-xs">
                    No FAQs published yet. Add a question using the form on the left.
                </div>
            @endforelse
        </div>
    </div>

</div>

<!-- Modal Dialog: EDIT FAQ Question -->
<div id="edit-faq-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl space-y-5 animate-scale-up">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-black text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-brand-600"></i> Edit FAQ Question
            </h3>
            <button type="button" onclick="closeEditFaqModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="edit-faq-form" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Question Title *</label>
                <input type="text" name="question" id="edit-faq-question" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Answer Content *</label>
                <textarea name="answer" id="edit-faq-answer" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditFaqModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-extrabold px-6 py-2.5 rounded-xl text-xs shadow-md shadow-brand-600/20 transition-all flex items-center gap-1.5">
                    Save Changes <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditFaqModal(faq) {
        document.getElementById('edit-faq-form').action = '/admin/faqs/' + faq.id;
        document.getElementById('edit-faq-question').value = faq.question || '';
        document.getElementById('edit-faq-answer').value = faq.answer || '';

        document.getElementById('edit-faq-modal').classList.remove('hidden');
    }

    function closeEditFaqModal() {
        document.getElementById('edit-faq-modal').classList.add('hidden');
    }
</script>
@endsection
