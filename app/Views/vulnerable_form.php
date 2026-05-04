<!DOCTYPE html>
<html>
<head>
    <title>Week 11 - Vulnerable Form</title>
</head>
<body>
    <h2>Submit Your Comment</h2>
    <form action="<?= base_url('securitylab/submit') ?>" method="post">

    <?= csrf_field() ?> 

    <label>Enter your name or comment:</label><br>
    <input type="text" name="user_input" required>
    <button type="submit">Submit</button>
</form>
</body>
</html>