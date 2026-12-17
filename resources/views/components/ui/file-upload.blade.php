@props([
    'name' => 'photo',
    'label' => 'Item Photograph',
    'hint' => 'PNG, JPG, or WEBP up to 5MB. Avoid showing sensitive numbers or IDs in public photos.',
])

<div
    x-data="{
        previewUrl: null,
        fileName: '',
        dragging: false,
        handleFile(file) {
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => this.previewUrl = e.target.result;
            reader.readAsDataURL(file);
        },
        clear() {
            this.previewUrl = null;
            this.fileName = '';
            this.$refs.input.value = '';
        }
    }"
    class="space-y-1.5"
>
    <label class="block text-sm font-medium text-ink-900">{{ $label }}</label>

    <div
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="dragging = false; handleFile($event.dataTransfer.files[0])"
        :class="dragging ? 'border-teal-600 bg-teal-50/60' : 'border-border-strong bg-slate-50/60 hover:bg-slate-50'"
        class="relative rounded-md border-2 border-dashed p-5 transition-colors"
    >
        <input
            x-ref="input"
            type="file"
            name="{{ $name }}"
            accept="image/*"
            @change="handleFile($event.target.files[0])"
            class="sr-only"
        />

        <template x-if="!previewUrl">
            <div class="flex flex-col items-center justify-center text-center py-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-md bg-white border border-border-subtle text-navy-900 mb-2.5">
                    <i data-lucide="upload-cloud" class="h-5 w-5"></i>
                </div>
                <p class="text-sm text-ink-700">
                    <button type="button" @click="$refs.input.click()" class="font-semibold text-navy-900 hover:text-teal-600 underline underline-offset-2 cursor-pointer">
                        Choose an image
                    </button>
                    or drag and drop here
                </p>
                <p class="mt-1 text-xs text-ink-500 max-w-md">{{ $hint }}</p>
            </div>
        </template>

        <template x-if="previewUrl">
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <img :src="previewUrl" alt="Uploaded preview" class="h-24 w-32 rounded border border-border-subtle object-cover bg-white" />
                <div class="flex-1 min-w-0 text-center sm:text-left">
                    <p class="text-sm font-medium text-ink-900 truncate" x-text="fileName"></p>
                    <p class="text-xs text-teal-700 mt-0.5">Image ready for submission</p>
                    <div class="mt-2.5 flex items-center justify-center sm:justify-start gap-2">
                        <button type="button" @click="$refs.input.click()" class="text-xs font-medium text-navy-900 hover:underline cursor-pointer">Replace</button>
                        <span class="text-slate-300">|</span>
                        <button type="button" @click="clear()" class="text-xs font-medium text-danger-600 hover:underline cursor-pointer">Remove</button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

