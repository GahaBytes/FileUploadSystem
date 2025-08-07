<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit a File</title>
</head>
<body>
    <?php
        if (!isset($_GET['fid'])) {

        } else {
            $document_id = $_GET['fid'];

            include './Api/View/Document.php';
            $document = new Document();
            $documentData = $document->fetchDocument($document_id);
        }
    ?>
    <div class="wrapper">
        <div class="from-container">
            <form action="./Api/Hook/UploadHk.php" method="post" enctype="multipart/form-data">
                <div value="Form-Header">
                    <h2>Update Document</h2>
                </div>
                <div class="from-control">
                    <input type="text" name="document_title" value="<?php echo $documentData['documentTitle']; ?>">
                </div>
                <div class="from-control">
                    <input type="text" name="document_desc" value="<?php echo $documentData['documentDesc'];?>">
                </div>
                <div class="from-control">
                    <input type="submit" name="UpdateDoc" value="Update Doc">
                </div>
            
            </form>
        </div>
    </div>
</body>
</html>