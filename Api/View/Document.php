<?php

include './Api/Config/DatabaseConfig.php';
class Document extends DatabaseConfig
{

    public function fetchDocument($document_id)
    {
        $fetchstmt = $this->integrate()->prepare('SELECT * FROM `documents` WHERE `documentId` = ?;');
        if (!$fetchstmt->execute([$document_id])) {
            return [
                'success' => false,
                'message' => "Server error"
            ];
        }
        if ($fetchstmt->rowCount() > 0) {
            $record = $fetchstmt->fetch(PDO::FETCH_ASSOC);
            return $record;
        } else {
            echo '<P align="center"> No Document Available</p>';
        }
    }
}
