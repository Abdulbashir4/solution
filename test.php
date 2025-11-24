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
    <div id="contentarea">
        <?php include'header_and_sidebar.php'; ?>
        <div class="mk_voucher">
            <div class="em_form">
        <form action="" method="post">
            <div class="em_name">
                <label for="em_name">Name:</label>
                <select name="em_name" id="em_name" required>
                    <option value="">--Select--</option>
                    <option value="05">basir</option>
                    <option value="10">nahid</option>
                    <option value="15">asik</option>
                </select>
                <button class="task_btn" type="button">Task: 01</button>
            </div>

            <div class="em_input">
                <label for="org_name">ORG Name:</label>
                <input  class="input_form" type="text" name="org_name" id="org_name" required>
            </div>

            <div class="em_input">
                <label for="order_by">Order By:</label>
                <input class="input_form" type="text" name="order_by" id="order_by">
            </div>

            <div class="em_input">
                <label for="details">Details:</label>
                <textarea name="details" id="details" rows="4" cols="40"></textarea>
            </div>

            <button class="form_btn" type="submit" name="submit_btn">Submit</button>
        </form>
    </div>
        </div>

    </div>
    
<script src="script.js"></script>
</body>
</html>