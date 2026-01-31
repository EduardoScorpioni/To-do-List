<?php
include 'db.php';

$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");

if ($result && $result->num_rows > 0) {
    // Percorrer os resultados da consulta
    while ($row = $result->fetch_assoc()):
?>
        <li class="<?= $row['completed'] ? 'completed' : '' ?>">
            <label>
                <input type="checkbox" class="checkbox-complete" data-id="<?= $row['id'] ?>" <?= $row['completed'] ? 'checked' : '' ?>>
                <span>
                    <?= htmlspecialchars($row["title"]) ?><br>
                    <small>Para: <?= htmlspecialchars($row["due_date"]) ?></small>
                </span>
            </label>
            <div>
                <button class="btn btn-edit" data-id="<?= $row['id'] ?>">Editar</button>
                <button class="btn btn-delete" data-id="<?= $row['id'] ?>">Excluir</button>
            </div>
        </li>
<?php
    endwhile;
} else {
    echo "<li>Sem tarefas para mostrar.</li>";
}
?>
