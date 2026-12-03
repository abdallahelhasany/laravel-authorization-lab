<div class="field">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value="{{ old('title', $document->title ?? '') }}" required>
  @error('title')<div class="field-error">{{ $message }}</div>@enderror
</div>
<div class="field">
  <label for="body">Body</label>
  <textarea id="body" name="body" required>{{ old('body', $document->body ?? '') }}</textarea>
  @error('body')<div class="field-error">{{ $message }}</div>@enderror
</div>
<div class="grid grid-2">
  <div class="field">
    <label for="department">Department</label>
    <select id="department" name="department">
      @foreach (['General', 'Engineering', 'Marketing', 'Finance'] as $dept)
        <option value="{{ $dept }}" @selected(old('department', $document->department ?? '') === $dept)>{{ $dept }}</option>
      @endforeach
    </select>
    @error('department')<div class="field-error">{{ $message }}</div>@enderror
  </div>
  <div class="field">
    <label for="sensitivity">Sensitivity</label>
    <select id="sensitivity" name="sensitivity">
      @foreach ([1 => '1 · Public', 2 => '2 · Internal', 3 => '3 · Confidential', 4 => '4 · Secret'] as $value => $label)
        <option value="{{ $value }}" @selected((int) old('sensitivity', $document->sensitivity ?? 1) === $value)>{{ $label }}</option>
      @endforeach
    </select>
    @error('sensitivity')<div class="field-error">{{ $message }}</div>@enderror
  </div>
</div>
