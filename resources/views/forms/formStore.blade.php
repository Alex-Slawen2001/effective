<form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label for="title"></label>
        <input type="text" name="title" id="title" required>
    </div>
    <div>
        <label for="description">Description:</label>
        <textarea name="description" id="description" required></textarea>
    </div>
    <div>
        <label for="priority">Priority:</label>
        <select name="priority" id="priority" required>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
    </div>
    <div>
        <label for="due_date">Due Date:</label>
        <input type="date" name="due_date" id="due_date" required>
    </div>
    <div>
        <button type="submit">Create Task</button>
    </div>
</form>
