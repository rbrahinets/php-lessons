<?php
    $title = "About";
    require "../components/header.php";
?>

<div class="container">
    <h1>About Us</h1>

    <form action="../hooks/check_get.php" method="get">
        <input type="text" name="username" placeholder="Enter name" class="form-control" /> <br />
        <input type="email" name="email" placeholder="Enter email" class="form-control" /> <br />
        <input type="password" name="password" placeholder="Enter password" class="form-control" /> <br />
        <textarea name="message" placeholder="Enter message" class="form-control"></textarea> <br />
        <input type="submit" value="Get" class="btn btn-primary" />
    </form>

    <br />
    <br />
    <br />

    <form action="../hooks/check_post.php" method="post">
        <input type="text" name="username" placeholder="Enter name" class="form-control" /> <br />
        <input type="email" name="email" placeholder="Enter email" class="form-control" /> <br />
        <input type="password" name="password" placeholder="Enter password" class="form-control" /> <br />
        <textarea name="message" placeholder="Enter message" class="form-control"></textarea> <br />
        <input type="submit" value="Post" class="btn btn-success" />
    </form>
</div>

<?php
    require "../components/footer.php";
?>
