<h2>Assign Task</h2>

<form method="POST" action="{{ route('tasks.store') }}">

    @csrf

    <label>Select Employee</label>

    <select name="assigned_to">

        @foreach($employees as $employee)

        <option value="{{ $employee->id }}">
            {{ $employee->name }}
        </option>

        @endforeach

    </select>

    <br><br>

    <input type="text"
           name="title"
           placeholder="Task Title">

    <br><br>

    <textarea name="description"
        placeholder="Task Description"></textarea>

    <br><br>

    <button type="submit">
        Assign Task
    </button>

</form>