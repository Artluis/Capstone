

<?php
 $host = '34.143.199.190'; 
 $dbname = 'it58';   
 $username = 'root';       
 $password = 'capstonedb';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("error:" . $e->getMessage());
}

$sql = "
    SELECT 
        COUNT(CASE WHEN action = 'login' THEN 1 END) AS login_count,
        COUNT(CASE WHEN action = 'update' THEN 1 END) AS update_count,
        COUNT(CASE WHEN action = 'insert' THEN 1 END) AS insert_count,
        COUNT(CASE WHEN action = 'delete' THEN 1 END) AS delete_count
    FROM audit_log
";

$stmt = $pdo->query($sql);

if ($stmt) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Count of IDs where action is 'login': " . $row['login_count'] . "<br>";
    echo "Count of IDs where action is 'update': " . $row['update_count'] . "<br>";
    echo "Count of IDs where action is 'insert': " . $row['insert_count'] . "<br>";
    echo "Count of IDs where action is 'delete': " . $row['delete_count'] . "<br>";
} else {
    echo "0 results";
}
$log = $row['login_count'];
$del = $row['delete_count'];
$ins = $row['insert_count'];
$upd = $row['update_count'];
 
$dataPoints = array(
	array("label"=> "Log In", "y"=> $row['login_count']),
	array("label"=> "Delete", "y"=> $row['delete_count']),
	array("label"=> "Insert", "y"=> $row['insert_count']),
	array("label"=> "Update", "y"=> $row['update_count'])
	
	
);
	
?>

<head>  
<script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	exportEnabled: true,
	title:{
		text: "sample graph"
	},
	subtitles: [{
		text: "audit log"
	}],
	data: [{
		type: "pie",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 16,
		indexLabel: "{label} - #percent%",
		yValueFormatString: "฿#,##0",
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
</script>
</head>
<body>
<div id="chartContainer" style="height: 370px; width: 100%;"></div>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>
