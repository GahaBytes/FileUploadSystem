<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Image</title>
    <link rel="stylesheet" href="./Assets/Css/App.css">
</head>

<body>
    <div class="wrapper">
        <div class="from-container">
            <form action="./Api/Hook/UploadHk.php" method="post" enctype="multipart/form-data">
                <div value="Form-Header">
                    <h2>Upload Document</h2>
                </div>
                <div class="from-control">
                    <input type="text" name="document_title" placeholder="Document Title">
                </div>
                <div class="from-control">
                    <input type="text" name="document_desc" placeholder="Document Desc">
                </div>
                <div class="from-control">
                    <input type="file" name="document_file">
                </div>
                <div class="form-control">
                    <input type="submit" value="Upload" name="UploadUser">
                </div>
            </form>
        </div>
    </div>

    <div class="document-container">
        <div class="document-header">
            <h2>Documents Gallery</h2>
        </div>
        <div class="documents">
            
            <?php 
            include './Api/View/Documents.php';
            $documents = new Documents();
            $documents->fetchDocuments();
            ?>
        </div>
    </div>
    
</body>

</html>