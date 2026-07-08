<?php
class Book
{
    public $title;
    public $author;
    public $price;


    public function display()
    {
        echo "
        <table border='1' cellpadding='10' cellspacing='0'>
            <tr>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Giá</th>
            </tr>

            <tr>
                <td>$this->title</td>
                <td>$this->author</td>
                <td>" . number_format($this->price) . " VNĐ</td>
            </tr>
        </table>";
    }
}


// Interface
interface Downloadable
{
    public function download();
}


// Ebook kế thừa Book
class Ebook extends Book implements Downloadable
{
    public $fileSize;
    public $file;


    // đọc dữ liệu từ file txt
    public function readBook($filename)
    {
        $this->file = $filename;

        $data = file($filename);

        foreach ($data as $line) {

            $item = explode(":", $line);

            $key = trim($item[0]);
            $value = trim($item[1]);


            if ($key == "Tên sách") {
                $this->title = $value;
            }

            if ($key == "Tác giả") {
                $this->author = $value;
            }

            if ($key == "Giá") {
                $this->price = $value;
            }

            if ($key == "Dung lượng") {
                $this->fileSize = $value;
            }
        }
    }


    // download file txt
   public function download()
{
    if (file_exists($this->file)) {

    
        $savePath = "downloads/" . basename($this->file);

        copy($this->file, $savePath);


        echo "Tải sách thành công!<br>";
        echo "File đã lưu tại: " . $savePath;

    } else {
        echo "Không tìm thấy file!";
    }
}


    // hiển thị ebook
    public function display()
    {
        parent::display();

        echo "
        <p>
        <b>Dung lượng:</b> $this->fileSize
        </p>


        <form method='post'>
            <button name='download'>
                Download sách
            </button>
        </form>
        ";
    }
}



// tạo Ebook
$ebook = new Ebook();


// đọc file sách
$ebook->readBook("books/php.txt");


// khi bấm download
if(isset($_POST['download']))
{
    $ebook->download();
}


// hiển thị thông tin
$ebook->display();


?>