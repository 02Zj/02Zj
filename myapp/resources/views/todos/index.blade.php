<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            width: 400px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            gap: 10px;
        }

        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .add-btn {
            background: #4CAF50;
            color: white;
        }

        .todo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 15px;
            padding: 10px;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .todo-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .todo-left input[type="text"] {
            border: none;
            background: transparent;
        }

        .done {
            text-decoration: line-through;
            color: gray;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .update-btn {
            background: #2196F3;
            color: white;
        }

        .delete-btn {
            background: #f44336;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>📝 Todo List</h2>

    <!-- ADD -->
    <form method="POST" action="/todos">
        @csrf
        <input type="text" name="title" placeholder="Add a task..." required>
        <button class="add-btn">+</button>
    </form>

    <!-- LIST -->
    @foreach($todos as $todo)
        <div class="todo-item">

            <form method="POST" action="/todos/{{ $todo->id }}" class="todo-left">
                @csrf
                @method('PUT')

                <input type="checkbox"
                       name="completed"
                       onchange="this.form.submit()"
                       {{ $todo->completed ? 'checked' : '' }}>

                <input type="text"
                       name="title"
                       value="{{ $todo->title }}"
                       class="{{ $todo->completed ? 'done' : '' }}">
            </form>

            <div class="actions">
                <!-- UPDATE -->
                <form method="POST" action="/todos/{{ $todo->id }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="title" value="{{ $todo->title }}">
                    <button class="update-btn">✔</button>
                </form>

                <!-- DELETE -->
                <form method="POST" action="/todos/{{ $todo->id }}">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn">✖</button>
                </form>
            </div>

        </div>
    @endforeach

</div>

</body>
</html>