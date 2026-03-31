function initializeTaskReorder() {
    const taskList = document.getElementById('task-list');

    if (!taskList) {
        return;
    }

    let draggedItem = null;

    taskList.querySelectorAll('[data-task-id]').forEach((item) => {
        item.addEventListener('dragstart', () => {
            draggedItem = item;
            item.classList.add('opacity-50');
        });

        item.addEventListener('dragend', () => {
            item.classList.remove('opacity-50');
            draggedItem = null;
        });

        item.addEventListener('dragover', (event) => {
            event.preventDefault();
        });

        item.addEventListener('drop', async (event) => {
            event.preventDefault();

            if (!draggedItem || draggedItem === item) {
                return;
            }

            const items = Array.from(taskList.children);
            const draggedIndex = items.indexOf(draggedItem);
            const targetIndex = items.indexOf(item);

            if (draggedIndex < targetIndex) {
                item.after(draggedItem);
            } else {
                item.before(draggedItem);
            }

            await saveTaskOrder(taskList);
        });
    });
}

async function saveTaskOrder(taskList) {
    const reorderUrl = taskList.dataset.reorderUrl;
    const projectId = taskList.dataset.projectId;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const tasks = Array.from(taskList.querySelectorAll('[data-task-id]')).map(
        (item) => Number(item.dataset.taskId)
    );

    try {
        const response = await fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                project_id: Number(projectId),
                tasks,
            }),
        });

        if (!response.ok) {
            throw new Error('Failed to reorder tasks.');
        }

        window.location.reload();
    } catch (error) {
        alert(error.message || 'Failed to reorder tasks.');
        window.location.reload();
    }
}

document.addEventListener('DOMContentLoaded', initializeTaskReorder);