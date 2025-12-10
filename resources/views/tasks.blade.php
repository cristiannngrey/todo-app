<!DOCTYPE html>
<html>
<head>
    <title>To-Do App</title>
</head>
<body>
    <h1>My Tasks</h1>  

    <form action="/tasks" method="post">
        @csrf
        <input type="text" name="title" placeholder="New Task">
        <button>Add</button>
    </form>

    <ul>
        @foreach ($tasks as $task )
            <li>
                {{ $task->title }}
                <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button>Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>