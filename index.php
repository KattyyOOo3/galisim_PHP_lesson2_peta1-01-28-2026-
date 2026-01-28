<?php 
    $length = $width = $area = 0;
    if (isset($_POST['compute'])){
        $length = $_POST['length'];
        $width = $_POST['width'];
        $area = $length * $width;
    }
?>
<!doctype html>
<html>
<head>
    <title>Area Calculator PHP EX. 2.4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form method="POST" action="">
            <h2>Area Calculator PHP Ex. 2.4</h2>
            
            <p>Length: <br><input type="text" name="length" value="<?= $length;?>"/></p>
            <p>Width: <br><input type="text" name="width" value="<?= $width;?>"/></p>
            <input type="submit" name="compute" value="Compute"/>
            <div class="result-box">
                <p>Total Area:</p>
                <input type="text" name="area" value="<?= $area;?>" submit/>
            </div>
        </form>
    </div>
</body>
</html>