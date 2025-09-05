document.addEventListener('DOMContentLoaded', () => {
    const list = document.getElementById('shopping-list');

    if (list) {
        list.addEventListener('click', async (e) => {
            const target = e.target;
            const li = target.closest('li');
            if (!li) return;

            const id = li.dataset.id;

            // チェックボックスの処理
            if (target.classList.contains('check-item')) {
                const isChecked = target.checked;
                li.classList.toggle('checked', isChecked);

                await fetch('app/update_item.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, checked: isChecked })
                });
            }

            // 削除ボタンの処理
            if (target.classList.contains('delete-btn')) {
                li.remove();

                await fetch('app/delete_item.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });
            }
        });
    }
});
