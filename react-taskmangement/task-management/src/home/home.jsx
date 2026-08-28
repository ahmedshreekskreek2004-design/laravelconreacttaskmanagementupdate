import { useState } from "react";
import TaskForm from "./TaskForm";
import TaskList from "./TaskList";

function Home() {

    const [tasks, setTasks] = useState([]);
    const [search, setSearch] = useState("");
    const [editingTask, setEditingTask] = useState(null);

   async function addTask(task) {
    const response = await fetch("http://127.0.0.1:8000/api/tasks", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(task)
    });

    const newTask = await response.json();

    setTasks([...tasks, newTask]);
}

   async function deleteTask(task) {
          const response = await fetch("http://127.0.0.1:8000/api/tasks", {
        method: "delete",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify(task)
    });

    const newTask = await response.json();

    setTasks([newTask]);
}
    

    function updateTask(task) {
        setEditingTask(task);
    }

async function saveUpdate(id, newTitle) {
    const response = await fetch("http://127.0.0.1:8000/api/tasks", {
        method: "PUT",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            id: id,
            title: newTitle
        })
    });

    const updatedTasks = await response.json();

    setTasks(updatedTasks);
    setEditingTask(null);
}    
    

    const filteredTasks = tasks.filter((task) =>
    task.title?.toLowerCase().includes(search.toLowerCase())
);

    return (
        <div>

            <h1>Task Management</h1>

            <div>
                <input
                    type="text"
                    value={search}
                    onChange={(e) => setSearch(e.target.value)}
                    placeholder="Search tasks..."
                />
            </div>

            <TaskForm
                addTask={addTask}
                editingTask={editingTask}
                saveUpdate={saveUpdate}
            />

            <TaskList
                tasks={filteredTasks}
                deleteTask={deleteTask}
                updateTask={updateTask}
            />

        </div>
    );

}
export default Home;

