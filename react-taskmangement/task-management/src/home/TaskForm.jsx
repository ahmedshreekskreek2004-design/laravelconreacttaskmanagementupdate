import { useState, useEffect } from "react";

function TaskForm({ addTask, editingTask, saveUpdate }) {

    const [title, setTitle] = useState("");

    useEffect(() => {
        if (editingTask) {
            setTitle(editingTask.title);
        }
    }, [editingTask]);

    function handleSubmit(e) {
        e.preventDefault();

        if (editingTask == null) {

            addTask({
                title: title
            });

        } else {

            saveUpdate(editingTask.id, title);

        }

        setTitle("");
    }

    return (
        <form onSubmit={handleSubmit}>

            <input
                type="text"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
            />

            <button type="submit">
                {editingTask ? "Update Task" : "Add Task"}
            </button>

        </form>
    );
}

export default TaskForm;