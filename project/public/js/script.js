// Функция асинхронной отправки данных методом POST/PUT
async function sendRequest(url, method, body) {
    try {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(body)
        };

        const response = await fetch(url, options);
        const result = await response.json();

        if (response.status === 200 || response.status === 201) {
            notifyUser(result.message, 'success');
            reloadPage();
        } else {
            notifyUser(result.error || 'Что-то пошло не так.', 'danger');
        }
    } catch (error) {
        notifyUser('Возникла ошибка при выполнении запроса.', 'danger');
    }
}

// Функция уведомления пользователя
function notifyUser(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Функция принудительной перезагрузки страницы
function reloadPage() {
    window.location.reload();
}

// Обработчики событий форм
document.addEventListener('DOMContentLoaded', () => {
    // Формы создания объектов
    const forms = document.querySelectorAll('.create-form');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            event.preventDefault();
            const formData = Object.fromEntries(new FormData(event.target));
            const submitButton = event.target.querySelector('[type="submit"]');
            submitButton.disabled = true;

            sendRequest(event.target.action, 'POST', formData);
        });
    });

    // Формы редактирования объектов
    const editForms = document.querySelectorAll('.edit-form');
    editForms.forEach(form => {
        form.addEventListener('submit', event => {
            event.preventDefault();
            const formData = Object.fromEntries(new FormData(event.target));
            const submitButton = event.target.querySelector('[type="submit"]');
            submitButton.disabled = true;

            sendRequest(event.target.action, 'PUT', formData);
        });
    });

    // Кнопки удаления объектов
    const deleteButtons = document.querySelectorAll('.delete-button');
    deleteButtons.forEach(button => {
        button.addEventListener('click', event => {
            const confirmation = confirm('Вы действительно хотите удалить элемент?');
            if (confirmation) {
                const objectId = event.target.dataset.objectId;
                const endpoint = `${event.target.dataset.endpoint}/${objectId}`;
                sendRequest(endpoint, 'DELETE', {});
            }
        });
    });
});