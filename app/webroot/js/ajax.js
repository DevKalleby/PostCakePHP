document.addEventListener('click', function (e) {
    const btn = e.target.closest('.ajax-delete-user');
    if (!btn) return;

    e.preventDefault();

    const id = btn.dataset.id;
    const url = btn.dataset.url;

    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }

    fetch(url + '/' + id, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('content').innerHTML = html;
    })
    .catch(err => {
        console.error(err);
        alert('Erro ao excluir usuário');
    });
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.ajax-delete-post');
    if (!btn) return;

    e.preventDefault();

    if (!confirm('Are you sure you want to delete this post?')) {
        return;
    }

    const id = btn.dataset.id;
    const url = btn.dataset.url;

    fetch(url + '/' + id, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('content').innerHTML = html;
    })
    .catch(() => {
        alert('Erro ao excluir post');
    });
});

document.addEventListener('click', function (e) {

    const btn = e.target.closest('.ajax-delete-group');
    if (!btn) return;

    e.preventDefault();

    if (!confirm('Are you sure you want to delete this group?')) {
        return;
    }

    const id = btn.dataset.id;
    const url = btn.dataset.url;

    fetch(url + '/' + id, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.text())
    .then(html => {
        document.getElementById('content').innerHTML = html;
    })
    .catch(() => {
        alert('Erro ao excluir grupo');
    });
});