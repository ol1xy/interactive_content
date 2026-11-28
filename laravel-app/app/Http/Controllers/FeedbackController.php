<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Tag;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('pages.form', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateFeedback($request);

        $feedback = Feedback::create([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'message'     => $validated['message'],
            'status'      => 'new',
            'is_urgent'   => $request->boolean('is_urgent'),
            'meta'        => [
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        ]);

        $feedback->tags()->sync($request->input('tags', []));

        return redirect()->route('data.show')->with('success', 'Заявка сохранена в базу данных!');
    }

    public function showData(Request $request)
    {
        $query = Feedback::with(['category', 'tags'])->latest();

        if ($request->boolean('urgent')) {
            $query->urgent();
        }

        if ($request->filled('status')) {
            $query->byStatus($request->input('status'));
        }

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $items = $query->get();

        return view('pages.table', compact('items'));
    }

    public function show(Feedback $feedback)
    {
        $feedback->load(['category.notes', 'tags', 'notes']);

        return view('pages.show', compact('feedback'));
    }

    public function edit(Feedback $feedback)
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('pages.edit', compact('feedback', 'categories', 'tags'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        $validated = $this->validateFeedback($request, true);

        $feedback->update([
            'category_id' => $validated['category_id'],
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'message'     => $validated['message'],
            'status'      => $validated['status'],
            'is_urgent'   => $request->boolean('is_urgent'),
        ]);

        $feedback->tags()->sync($request->input('tags', []));

        return redirect()->route('data.detail', $feedback)->with('success', 'Заявка обновлена!');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('data.show')->with('success', 'Заявка перемещена в корзину!');
    }

    public function restore(int $id)
    {
        $feedback = Feedback::onlyTrashed()->findOrFail($id);
        $feedback->restore();

        return redirect()->route('data.show')->with('success', 'Заявка восстановлена!');
    }

    public function addNote(Request $request, Feedback $feedback)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:500'],
        ], [
            'body.required' => 'Введите текст заметки',
            'body.min'      => 'Заметка слишком короткая (минимум 2 символа)',
        ]);

        $feedback->notes()->create($validated);

        return back()->with('success', 'Заметка добавлена!');
    }

    private function validateFeedback(Request $request, bool $includeStatus = false): array
    {
        $rules = [
            'name'        => ['required', 'string', 'min:2', 'max:49'],
            'email'       => ['required', 'email'],
            'message'     => ['required', 'string', 'min:5', 'max:1000'],
            'category_id' => ['required', 'exists:categories,id'],
            'is_urgent'   => ['nullable', 'boolean'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
        ];

        if ($includeStatus) {
            $rules['status'] = ['required', 'in:new,in_progress,resolved'];
        }

        return $request->validate($rules, [
            'name.required'        => 'Пожалуйста, укажите ваше имя',
            'name.min'             => 'Имя должно содержать минимум 2 символа',
            'email.required'       => 'Введите адрес электронной почты',
            'email.email'          => 'Укажите корректный email (например, user@mail.ru)',
            'message.required'     => 'Напишите текст сообщения',
            'message.min'          => 'Сообщение слишком короткое (минимум 5 символов)',
            'category_id.required' => 'Выберите категорию',
            'category_id.exists'   => 'Выбрана несуществующая категория',
        ]);
    }
}
