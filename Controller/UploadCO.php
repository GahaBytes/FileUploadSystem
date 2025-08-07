<?php
include './../Model/DocumentCM.php';
class UploadCO extends DocumentCM
{
    //Defining Porperties
    private $documentId;
    private $documentTitle;
    private $documentDesc;
    private $documentFile;
    private $documentName;
    private $documentType;
    private $documentError;
    private $documentSize;
    private $tmp_name;
    private $destinationDir;

    //Defining Constructor
    public function __construct($documnet_id, $document_title, $document_desc, $document_file)
    {
        $this->documentId = $documnet_id;
        $this->documentTitle = $document_title;
        $this->documentDesc = $document_desc;
        $this->documentFile = $document_file;
        $this->documentName = $this->documentFile['name'] ?? "";
        $this->documentType = $this->documentFile['type'] ?? "";
        $this->documentError = $this->documentFile['error'] ?? "";
        $this->documentSize = $this->documentFile['size'] ?? "";
        $this->tmp_name = $this->documentFile['tmp_name'] ?? "";
        $this->destinationDir = "./../../uploads/" . $this->documentName;
    }
    public function introduceDoc()
    {
        if ($this->IsEmptyInputs() == true) {
            header("Location: ./../../index.php?msg=empty_inputs");
            exit();
        }
        if ($this->isUploadOk() == false) {
            header("Location: ./../../index.php?msg=uploaded_failed");
            exit();
        }
        if ($this->isTypeValid() == false) {
            header("Location: ./../../index.php?msg=Invalid_Type");
            exit();
        }
        if ($this->isSizeValid() == false) {
            header("Location: ./../../index.php?msg=over_sized");
            exit();
        }
        if ($this->isFileAlreadyExists() == true) {
            header("Location: ./../../index.php?msg=Document_Already_exists");
            exit();
        }
        if ($this->isFileMoved() == false) {
            header("Location: ./../../index.php?msg=File_don't_moved");
            exit();
        }
        $this->appendDocument($this->documentTitle, $this->documentDesc, $this->documentName, $this->documentType, $this->documentSize);
    }

    public function eliminateDoc()
    {
        $documentFile = $this->fetchFileName($this->documentId);
        if ($this->isFileUnlinked($documentFile) == false) {
            $response = [
                'success' => false,
                'message' => 'failed_to_unlinked'
            ];
        }
        $response = $this->removeDoc($this->documentId);
        return $response;
    }

    public function updateDocument() {
        
        if ($this->isEmptyInputs() == false) {    
            $response =[
                'success'=> false,
                'message'=> 'failed_to_update'
            ];

            $response = $this->modifyDocument($this->documentId, $this->documentTitle, $this->documentDesc);
            return $response;
        }
    }

    private function isFileUnlinked($documentFile)
    {
        if (unlink("./../../uploads/".$documentFile)) {
            return true;
        } else {
            return false;
        }
    }
    private function IsEmptyInputs()
    {
        if (empty($this->documentTitle) || empty($this->documentDesc) || empty($this->documentFile)) {
            return true;
        } else {
            return false;
        }
    }
    private function isUploadOk()
    {
        if ($this->documentError > 0) {
            return false;
        } else {
            return true;
        }
    }
    private function isTypeValid()
    {
        if ($this->documentType != "application/pdf" && $this->documentType != "application/vnd.openxmlformats-officedocument.wordprocessingml.document" && $this->documentType != "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" && $this->documentType != "application/vnd.ms-excel") {
            return false;
        } else {
            return true;
        }
    }
    private function isSizeValid()
    {
        if ($this->documentSize > 10000000) {
            return false;
        } else {
            return true;
        }
    }
    private function isFileAlreadyExists()
    {
        if (file_exists($this->destinationDir)) {
            return true;
        } else {
            return false;
        }
    }
    private function isFileMoved()
    {
        if (move_uploaded_file($this->tmp_name, $this->destinationDir)) {
            return true;
        } else {
            return false;
        }
    }
}
