function TaskList({ tasks, deleteTask, updateTask }) {

    return (
        <div>
            {tasks.map((task) => (
                <div key={task.id}>

                    <p>{task.title}</p>

                    <button onClick={() => updateTask(task)}>
                        Update
                    </button>

                    <button onClick={() => deleteTask(task)}>
                        Delete
                    </button>

                </div>
            ))}
        </div>
    );
}

export default TaskList;