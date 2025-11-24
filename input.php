<?php include'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4D Solution</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include'header_and_sidebar.php'; ?>
    <div class="mainbox">
    <div class="input">
        <h1>Pleade Update Your Work</h1>
        <form action="">
            <label for="">ORG Name :</label>
            <input type="text">
            <label for="">Order By :</label>
            <input type="text">
            <label for="">Note :</label>
            <input type="text">
            <label for="">Details :</label>
            <input type="textarea">
            <label for="">Work Type :</label> 
            <select name="" id="">
                <option value="">Repair</option>
                <option value="">Inspection</option>
                <option value="">Office Work</option>
            </select>
            <div class="btn">
                <button>Submit</button><button>Update</button>
            </div>
            
        </form>
    </div>
    </div>








<script src="script.js"></script>
</body>
</html>