<?php
session_start();
if (!isset($_SESSION['seats'])) {
    $_SESSION['seats'] = array_fill(1, 30, false);
}

$msg = '';
if (isset($_POST['book'])) {
    $seat = (int)$_POST['seat'];
    if ($seat >= 1 && $seat <= 30) {
        if (!$_SESSION['seats'][$seat]) {
            $_SESSION['seats'][$seat] = true;
            $msg = "Seat $seat booked!";
        } else {
            $msg = "Seat $seat already booked.";
        }
    }
}

if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Airplane Booking</title>
<style>
body{font-family:Arial;padding:20px}
.seating-row{margin:6px 0;display:flex;align-items:center;gap:6px}
.seat{display:inline-flex;width:44px;height:44px;margin:0;padding:0;align-items:center;justify-content:center;border-radius:6px;cursor:pointer;border:1px solid #999;user-select:none}
.available{background:#90ee90}
.booked{background:#ff7f7f;cursor:not-allowed}
.aisle{margin-left:12px}
.legend-item{display:inline-flex;align-items:center;gap:6px;margin-right:12px}
</style>
</head>
<body>
<h2>Airplane Seat Booking</h2>
<?php if ($msg): ?><p style="color:blue"><?= $msg ?></p><?php endif; ?>
<form method="POST" style="margin-bottom:20px">
    <input type="number" name="seat" min="1" max="30" placeholder="Seat number (1-30)" required>
    <button type="submit" name="book">Book Seat</button>
    <small style="margin-left:12px;color:#666">(click a green seat to fill)</small>
</form>
<h3>Seating Layout (Rows 1-5, 6 seats each)</h3>
<div>
<?php
$seats = $_SESSION['seats'];
for ($row = 1; $row <= 5; $row++) {
    echo "<div class='seating-row'><strong style='width:70px'>Row $row:</strong> ";
    for ($col = 1; $col <= 6; $col++) {
        $seatNum = ($row - 1) * 6 + $col;
        $isBooked = $seats[$seatNum];
        $class = $isBooked ? 'seat booked' : 'seat available';
        $aisle = ($col == 4) ? ' aisle' : '';
        $title = $isBooked ? 'Booked' : 'Available - click to select';
        $data = "data-seat='$seatNum' title='$title' role='button'";
        $clickable = $isBooked ? '' : 'data-clickable=1';
        echo "<span class='$class$aisle' $data $clickable>$seatNum</span>";
    }
    echo "</div>";
}
?>
</div>
<p>
    <span class="legend-item"><span class="seat available">&nbsp;</span> Available</span>
    <span class="legend-item"><span class="seat booked">&nbsp;</span> Booked</span>
</p>
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('[data-clickable]').forEach(function(el){
        el.addEventListener('click', function(){
            var seat = this.getAttribute('data-seat');
            var input = document.querySelector('input[name="seat"]');
            if (input) { input.value = seat; input.focus(); }
        });
    });
});
</script>
<a href="?reset=1">Reset All Seats</a>
</body></html>
