<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include './../Controller/UploadCO.php';
if (!isset($_POST['UploadUser']) && !isset($_GET['fid']) && !isset($_POST['UpdateDoc'])) {
    exit(json_encode(['success' => false, 'message' => "Invalid Request"]));
} else if (isset($_POST['UploadUser'])) {
    $doc_tittle = $_POST['document_title'];
    $doc_desc = $_POST['document_desc'];
    $doc_file = $_FILES['document_file'];

    echo "Document Tittle:$doc_tittle";
    echo "Documnet Desc:$doc_desc";
    print_r($doc_file);

    $addDoc = new UploadCO(null, $doc_tittle, $doc_desc, $doc_file);
    $addDoc->introduceDoc();
    header("Location: ./../../index.php?msg=upload_success");
} else if (isset($_GET['fid'])) {
    $document_id = $_GET['fid'];
    $deleteDoc = new UploadCO(
        $document_id,
        null,
        null,
        null
    );
    $res = $deleteDoc->eliminateDoc();
    header("Location: ./../../index.php?msg=" . $res['message']);
} else if (isset($_POST['UpdateDoc'])) {
    $document_id = $_POST['documentid'];
    $document_title = $_POST['document_title'];
    $document_desc = $_POST['doument_desc'];

    $update = new UploadCO(
        $document_id,
        $document_title,
        $document_desc,
        ""
    );
    $res = $update->updateDocument();

    if ($res["success"] == false) {
        header("Location:./../../edit-file.php?msg=" . $res['message']);
    } else {
        header("Location: ./../../index.php?msg=" . $res['message']);
    }
}
