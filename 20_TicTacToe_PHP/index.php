<?php
session_start();
if (!isset($_SESSION['board']) || isset($_GET['reset'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['turn'] = 'X';
    $_SESSION['winner'] = '';
}

if (isset($_POST['cell']) && !$_SESSION['winner']) {
    $i = (int)$_POST['cell'];
    if ($_SESSION['board'][$i] === '') {
        $_SESSION['board'][$i] = $_SESSION['turn'];
        $_SESSION['turn'] = $_SESSION['turn'] === 'X' ? 'O' : 'X';

        $b = $_SESSION['board'];
        $lines = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
        foreach ($lines as $l) {
            if ($b[$l[0]] && $b[$l[0]] === $b[$l[1]] && $b[$l[1]] === $b[$l[2]]) {
                $_SESSION['winner'] = $b[$l[0]];
                break;
            }
        }
        if (!$_SESSION['winner'] && !in_array('', $b)) $_SESSION['winner'] = 'Draw';
    }
}

$board = $_SESSION['board'];
$winner = $_SESSION['winner'];
$turn = $_SESSION['turn'];
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Tic Tac Toe</title>
<style>
body{font-family:Arial;padding:20px;text-align:center}
.cell{width:80px;height:80px;font-size:36px;cursor:pointer;border:2px solid #333;background:#fff}
.cell:hover{background:#f0f0f0}
table{margin:auto;border-collapse:collapse}
</style>
</head>
<body>
<h2>Tic Tac Toe</h2>
<?php if ($winner): ?>
  <h3><?= $winner === 'Draw' ? "It's a Draw!" : "Winner: $winner 🎉" ?></h3>
<?php else: ?>
  <h3>Turn: <?= $turn ?></h3>
<?php endif; ?>
<table>
<?php for ($r = 0; $r < 3; $r++): ?>
<tr>
  <?php for ($c = 0; $c < 3; $c++):
    $i = $r * 3 + $c;
  ?>
  <td>
    <?php if ($board[$i] || $winner): ?>
      <button class="cell" disabled><?= $board[$i] ?></button>
    <?php else: ?>
      <form method="POST" style="margin:0">
        <input type="hidden" name="cell" value="<?= $i ?>">
        <button class="cell" type="submit"></button>
      </form>
    <?php endif; ?>
  </td>
  <?php endfor; ?>
</tr>
<?php endfor; ?>
</table>
<br><a href="?reset=1">New Game</a>
</body></html>
