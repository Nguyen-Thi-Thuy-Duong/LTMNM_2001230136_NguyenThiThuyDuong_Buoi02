<?php

// Class cha
class Book
{
    public $title;
    public $author;
    public $price;

    public function display()
    {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "
        <tr>
            <th>Tên sách</th>
            <th>Tác giả</th>
            <th>Giá</th>
        </tr>";

        echo "
        <tr>
            <td>$this->title</td>
            <td>$this->author</td>
            <td>" . number_format($this->price) . " VNĐ</td>
        </tr>";

        echo "</table>";
    }
}
// tạo interface
interface Downloadable
{
    public function download();
}

class Ebook extends Book implements Downloadable
{
    public $fileSize;


    public function download()
    {
        echo "Đang tải sách: " . $this->title . "<br>";
        echo "Dung lượng file: " . $this->fileSize . " MB<br>";
    }


    public function display()
    {
        parent::display();

        echo "Dung lượng Ebook: " . $this->fileSize . " MB<br>";
    }
}


// khởi Tạo Ebook
$ebook = new Ebook();

$ebook->title = "PHP";
$ebook->author = "Nguyễn Thị Thùy Dương";
$ebook->price = 150000;
$ebook->fileSize = 25;

$ebook->display();

echo "<br>";

$ebook->download();

?>