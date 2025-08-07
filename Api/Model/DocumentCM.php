<?php
include './../Config/DatabaseConfig.php';
//Defining class for database interactions
class DocumentCM extends DatabaseConfig
{
    protected function appendDocument(
        $document_tittle,
        $document_desc,
        $document_file,
        $document_type,
        $document_size,
    ) {
        $now = date('Y-m-d H:i:s'); // Current timestamp

        $stashstmt = $this->integrate()->prepare('INSERT INTO `documents` (`documentTitle`, `documentDesc`, `documentFile`, `documentType`, `documentSize`, `documentAddedDate`) VALUES(?,?,?,?,?, ?)');
        if (!$stashstmt->execute([$document_tittle, $document_desc, $document_file, $document_type, $document_size, $now])) {
            header("Location: ./../../index.php/?msg=server_error");
            exit();
        }
        $stashstmt = null;
    }

    protected function removeDoc($document_id)
    {
        $remstmt = $this->integrate()->prepare('DELETE FROM `documents` WHERE `documentId`=?;');
        if (!$remstmt->execute([$document_id])) {
            return [
                'success' => true,
                'message' => 'deletion_failed'
            ];
        }
        return [
            'success' => true,
            'message' => "deletion_success"
        ];
    }

    protected function modifyDocument($document_id, $document_title, $document_desc)
    {
        $upstmt = $this->integrate()->prepare('UPDATE `documents` SET `documentTitle` =?, `documentDesc` WHERE `documentId` = ?;');
        if (!$upstmt->execute([$document_id, $document_title, $document_desc])) {
            return [
                'success' => false,
                'message' => 'server_error'
            ];
        }
        return [
            'success' => true,
            'message' => 'document_update'
        ];
    }

    protected function fetchFileName($document_id)
    {
        $fetchstmt = $this->integrate()->prepare('SELECT `documentFile` FROM `documents` WHERE `documentId`=?;');

        if (!$fetchstmt->execute([$document_id])) {
            return [
                'success' => false,
                'message' => "fetching_error"
            ];
        }
        if ($fetchstmt->rowCount() > 0) {
            $record = $fetchstmt->fetch(PDO::FETCH_ASSOC);
            return $record["documntFile"];
        } else {
            return ['success' => false, 'message' => 'No_data_available'];
        }
    }
}
