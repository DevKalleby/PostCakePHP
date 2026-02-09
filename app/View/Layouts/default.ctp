<?php
$cakeDescription = __d('cake_dev', 'CakePHP: the rapid development php framework');
$cakeVersion = __d('cake_dev', 'CakePHP %s', Configure::version())
    ?>
<!DOCTYPE html>
<html>

<head>
    <?php echo $this->Html->charset(); ?>
    <title>
        <?php echo $cakeDescription ?>:

        <?php echo $this->fetch('title'); ?>
    </title>
    <?php
    echo $this->Html->meta('icon');

    echo $this->Html->css('cake.generic');

    echo $this->fetch('meta');
    echo $this->fetch('css');
    echo $this->fetch('script');
    ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/tailwind-config.js"></script>
    
</head>

<script>
(function () {

    function loadContent(url, options = {}) {
        return fetch(url, options)
            .then(function (response) {
                if (response.redirected) {
                    return fetch(response.url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                }
                return response;
            })
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                var content = document.getElementById('content');
                if (content) {
                    content.innerHTML = html;
                }
            })
            .catch(function (err) {
                console.error('AJAX error:', err);
            });
    }

    document.addEventListener('click', function (e) {
        var link = e.target.closest('.ajax-link');
        if (!link) return;

        e.preventDefault();

        loadContent(link.href, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(() => {
            reloadHeader();
        });
    });

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('.ajax-form');
        if (!form) return;

        e.preventDefault();

        var formData = new FormData(form);

        loadContent(form.action, {
            method: form.method || 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(() => {
            reloadHeader();
        });
    });

    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.ajax-login-form');
        if (!form) return;

        e.preventDefault();

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('content').innerHTML = html;
            reloadHeader(); 
        })
        .catch(() => {
            alert('Erro ao efetuar login');
        });
    });

    function reloadHeader() {
        fetch('<?= $this->Html->url(['controller' => 'pages', 'action' => 'ajaxheader']) ?>', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('header').innerHTML = html;
        })
        .catch(err => console.error('Erro ao carregar header:', err));
    }

    document.addEventListener('DOMContentLoaded', function() {
        reloadHeader();
    });

})();
</script>






<body class="bg-gray-100 font-sans text-gray-800">

    <div id="container" class="max-w-7xl mx-auto">

        <div id="header">
            

            <div class="flex items-center gap-4">
                <?php echo $this->Html->link(
                    'CakePHP',
                    'https://cakephp.org',
                    [
                        'class' => '
                text-blue-200
                hover:text-white
                hover:underline
                transition
                duration-200
                font-medium
            '
                    ]
                ); ?>

                
            </div>
        </div>


        <div id="flash">
            <?php echo $this->Session->flash(); ?>
        </div>



        <div id="content" class="mt-6 mb-6 p-6 bg-white shadow-md rounded-lg">

            <?php echo $this->Session->flash(); ?>

            <?php echo $this->fetch('content'); ?>

        </div>



    </div>
<?php echo $this->Html->script('ajax'); ?>
</body>

<script>
    function loadPage(url) {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", url, true);
        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                document.getElementById("content").innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    }
</script>

</html>