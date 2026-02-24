<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Todo;

class TodoController extends Controller
{
        public function index()
    {
        $todos = $this->todo->all();

        return view('todo.index', ['todos' => $todos]);
    }
        public function create()
    {
        // dd('新規作成画面のルート実行！');
        return view('todo.create');
    }
        public function store(Request $request)
    {
        $inputs = $request->all();
        // $todo = new Todo(); 
        // $todo->fill($inputs);
        // $todo->save();
        $this->todo->fill($inputs); // 変更
        $this->todo->save(); // 変更
        return redirect()->route('todo.index');
    }
        public function show($id)
    {
        $todo = $this->todo->find($id);
        return view('todo.show', ['todo' => $todo]);
    }
    private $todo;
        public function __construct(Todo $todo)
    {
         $this->todo = $todo;
    }
        // TODO: ルートパラメータを引数に受け取る
        public function edit($id)
    {
        // TODO: 編集対象のレコードの情報を持つTodoモデルのインスタンスを取得
        $todo = $this->todo->find($id);
        // dd($todo);
        return view('todo.edit', ['todo' => $todo]);
    }
}