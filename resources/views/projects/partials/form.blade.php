@php($p = $project ?? null)

<div>
    <label class="block text-sm font-medium mb-1">Name</label>
    <input type="text" name="name" value="{{ old('name', $p->name ?? '') }}"
           class="w-full border rounded px-3 py-2 text-sm @error('name') border-red-500 @enderror">
    @error('name')
        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">Description</label>
    <textarea name="description" rows="4"
              class="w-full border rounded px-3 py-2 text-sm @error('description') border-red-500 @enderror">{{ old('description', $p->description ?? '') }}</textarea>
    @error('description')
        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Start date</label>
        <input type="date" name="start_date"
               value="{{ old('start_date', isset($p->start_date) ? $p->start_date?->format('Y-m-d') : '') }}"
               class="w-full border rounded px-3 py-2 text-sm @error('start_date') border-red-500 @enderror">
        @error('start_date')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Deadline</label>
        <input type="date" name="deadline"
               value="{{ old('deadline', isset($p->deadline) ? $p->deadline?->format('Y-m-d') : '') }}"
               class="w-full border rounded px-3 py-2 text-sm @error('deadline') border-red-500 @enderror">
        @error('deadline')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
