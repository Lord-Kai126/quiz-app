@extends('layouts.admin')

@section('content')
<div class="between">
    <h1>Questions ({{ $questions->total() }})</h1>
    <div class="row">
        <a href="{{ route('admin.questions.import.form') }}" class="btn ghost">
            Import from Open Trivia DB
        </a>
        <a href="{{ route('admin.questions.create') }}" class="btn">Add question</a>
    </div>
</div>

<form method="GET" class="row gap">
    <input name="q" value="{{ request('q') }}" placeholder="Search questions"
          >
    <select name="group" id="group" aria-label="Group">
        <option value="">Both groups</option>
        <option value="khmer" @selected(request('group') === 'khmer')>Khmer</option>
        <option value="general" @selected(request('group') === 'general')>General Knowledge</option>
    </select>
    <input type="search" id="find" placeholder="Type a category name" aria-label="Find category" autocomplete="off"
          >
    <select name="category" id="category" aria-label="Category">
        <option value="">All categories</option>
        @foreach (\App\Models\Category::groups() as $group => $items)
            <optgroup label="{{ $group === 'khmer' ? 'Khmer' : 'General Knowledge' }}" data-group="{{ $group }}">
                @foreach ($items as $slug => $name)
                    <option value="{{ $slug }}" @selected(request('category') === $slug)>{{ $name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <button type="submit" class="btn">Filter</button>
</form>

<script>
    (() => {
        const group = document.getElementById('group'), find = document.getElementById('find'), list = document.getElementById('category');
        const all = [...list.querySelectorAll('optgroup')].map(g => [g, [...g.children]]);
        const all_option = list.options[0];

        // Rebuild the list to match the chosen group and the typed text.
        function update() {
            const text = find.value.trim().toLowerCase(), chosen = list.value;
            const groups = [];
            for (const [g, options] of all) {
                if (group.value && g.dataset.group !== group.value) continue;
                g.replaceChildren(...options.filter(o => o.text.toLowerCase().includes(text)));
                if (g.children.length) groups.push(g);
            }
            list.replaceChildren(all_option, ...groups);
            const matches = groups.flatMap(g => [...g.children]);
            list.value = matches.some(o => o.value === chosen) ? chosen : (text && matches.length ? matches[0].value : '');
        }

        group.addEventListener('change', update);
        find.addEventListener('input', update);
        update();
    })();
</script>

@if ($errors->any())
    <p class="flash">{{ $errors->first() }}</p>
@endif

<div class="between gap">
    <form id="bulk" method="POST" action="{{ route('admin.questions.bulk') }}"
          onsubmit="return confirm('Delete the selected questions?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn danger">Delete selected</button>
    </form>

    <div class="row">
    <a href="{{ route('admin.categories.index') }}" class="btn ghost">Categories</a>
    <a href="{{ route('admin.questions.trash') }}" class="btn ghost">Deleted questions</a>
    </div>
</div>




<div class="scroll">
    <table>
        <thead class="muted">
            <tr>
                <th>
                    <input type="checkbox" aria-label="Select all on this page"
                           onchange="document.querySelectorAll('input[name=&quot;selected[]&quot;]').forEach(box => box.checked = this.checked)">
                </th>
                <th>Question</th>
                <th>Category</th>
                <th>Khmer</th>
                <th>Answer</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($questions as $item)
                <tr>
                    <td><input type="checkbox" name="selected[]" value="{{ $item->id }}" form="bulk" aria-label="Select question"></td>
                    <td>{{ \Illuminate\Support\Str::limit($item->getRawOriginal('question'), 80) }}</td>
                    <td>{{ config('quiz.categories.'.$item->category.'.en', $item->category) }}</td>
                    <td>{{ $item->question_km ? 'Yes' : 'No' }}</td>
                    <td>{{ chr(64 + $item->correct_option) }}</td>
                    <td>
                        <a href="{{ route('admin.questions.edit', $item) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.questions.destroy', $item) }}"
                              onsubmit="return confirm('Delete this question? You can restore it later.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="link red">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">No questions found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="gap">{{ $questions->links('admin.pages') }}</div>
@endsection
