
<?php
$folder = "book_pdfs/";
$files = glob($folder . "*.pdf");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Download Books PDF</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">
    <h2>Download Books PDF</h2>

    <h3>Available Books</h3>

    <?php if (count($files) > 0) { ?>
        <?php foreach ($files as $file) { ?>
            <p>
                <?php echo htmlspecialchars(
                    basename($file, ".pdf")
                ); ?>

                <a href="<?php echo htmlspecialchars($file); ?>"
                   download>
                    Download PDF
                </a>
            </p>
        <?php } ?>
    <?php } else { ?>
        <p>No PDF books available.</p>
    <?php } ?>

    <p><a href="index.php">Back to Home</a></p>
</div>

</body>
</html>