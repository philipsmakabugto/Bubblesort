<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: #f0f0f0;
}
.container {
    width: 400px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
input, select {
    width: 90%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    margin-top: 15px;
    padding: 10px 25px;
    border: none;
    background: violet;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
.result {
    margin-top: 20px;
    padding: 15px;
    background: #fafafa;
    border-radius: 5px;
    border: 1px solid #ddd;
}
</style>
</head>
<body>

<div class="container">
<h2 style="color: violet";>Bubble Sort Program</h2>

<form method="post">
    <input type="text" name="numbers" placeholder="Enter numbers separated by commas" required>
    <select name="order" required>
        <option value="asc">Ascending</option>
        <option value="desc">Descending</option>
    </select>
    <button type="submit">Sort</button>
</form>

<?php
function bubbleSort($arr, $order) {
    $n = count($arr);
    $swaps = 0;
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if (($order == "asc" && $arr[$j] > $arr[$j + 1]) ||
                ($order == "desc" && $arr[$j] < $arr[$j + 1])) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                $swaps++;
            }
        }
    }
    return [$arr, $swaps];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numbers = array_map('intval', explode(",", $_POST["numbers"]));
    $order = $_POST["order"];
    list($sorted, $swaps) = bubbleSort($numbers, $order);
    echo "<div class='result'>";
    echo "Original Array: [" . implode(", ", $numbers) . "]<br>";
    echo "Sorted ($order): [" . implode(", ", $sorted) . "]<br>";
    echo "Total Swaps: $swaps";
    echo "</div>";
}
?>

</div>

</body>
</html>
