<?php include 'inc/header.php'; ?>

<div class="content">
    <h1>Город сегодня</h1>
    <div class="page">
            <div class="sidebar">
                <p><a href="frame/edu.php" target="iFrame">Образование</a></p>
                <p><a href="frame/trans.php" target="iFrame">Транспорт</a></p>
                <p><a href="frame/relig.php" target="iFrame">Религия</a></p>
                <p><a href="frame/cult.php" target="iFrame">Культура</a></p>
            </div>
        <div class="frame">
            <iframe src="frame/edu.php" height="400" name="iFrame"></iframe>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>