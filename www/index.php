<?php session_start(); ?>
<!DOCTYPE html><html><body>

<?php if (!empty($_SESSION['errors'])): ?>
    <p style="color:red"><?= implode('<br>', $_SESSION['errors']) ?></p>
    <?php unset($_SESSION['errors']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['data'])): ?>
    <h3>Данные из формы:</h3>
    <p>Имя: <?= htmlspecialchars($_SESSION['data']['username']) ?></p>
    <p>Email: <?= htmlspecialchars($_SESSION['data']['email']) ?></p>
<?php else: ?>
    <p><a href="form.html">Заполнить форму</a></p>
<?php endif; ?>

<h3>Данные из API:</h3>
<div id="api-data">
<?php if (!empty($_SESSION['api_data'])): ?>
    <?php if (isset($_SESSION['api_data']['error'])): ?>
        <p style="color:red"> <?= htmlspecialchars($_SESSION['api_data']['error']) ?></p>
    <?php else: ?>
        <p><b><?= htmlspecialchars($_SESSION['api_data']['name'] ?? 'N/A') ?></b></p>
        <p><?= strip_tags($_SESSION['api_data']['summary'] ?? '') ?></p>
        <?php if (!empty($_SESSION['api_data']['updated_at'])): ?>
            <small>Обновлено: <?= $_SESSION['api_data']['updated_at'] ?></small>
        <?php endif; ?>
    <?php endif; ?>
<?php else: ?>
    <p>Нет данных</p>
<?php endif; ?>
</div>

<button onclick="updateApi()">🔄 Обновить данные из API</button>
<p id="status"></p>

<?php
require_once 'UserInfo.php';
$info = UserInfo::getInfo();
echo "<h3>Информация:</h3>";
foreach ($info as $k => $v) echo "<p>$k: " . htmlspecialchars($v) . "</p>";
?>

<h3>Cookies:</h3>
<p>username: <?= htmlspecialchars($_COOKIE['username'] ?? 'нет') ?></p>

<hr>
<p><a href="form.html">Форма</a> | <a href="view.php">Все данные</a></p>

<script>
function updateApi() {
    const status = document.getElementById('status');
    const apiData = document.getElementById('api-data');
    status.innerText = 'Загрузка...';
    
    fetch('api_update.php')
        .then(r => r.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data.error) {
                    apiData.innerHTML = '<p style="color:red">❌ ' + data.error + '</p>';
                } else {
                    apiData.innerHTML = '<p><b>' + (data.name || 'N/A') + '</b></p><p>' + (data.summary || '') + '</p>' + (data.updated_at ? '<small>Обновлено: ' + data.updated_at + '</small>' : '');
                }
                status.innerText = '✅ Обновлено!';
            } catch (e) {
                status.innerText = '❌ Ошибка формата ответа';
            }
        })
        .catch(() => status.innerText = '❌ Ошибка сети');
}
</script>
</body></html>
