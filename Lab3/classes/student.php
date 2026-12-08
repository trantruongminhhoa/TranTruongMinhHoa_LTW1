<?php

class Student
{
    // ======= Properties =======
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public string $className;

    // ======= Constructor =======
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp,
        string $className = ""
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
        $this->className = $className;
    }

    // ======= Methods =======

    /**
     * Tính tổng điểm 3 môn.
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp;
    }

    /**
     * Tính tuổi dựa trên năm sinh.
     * @return int
     */
    public function getAge(): int
    {
        return (int) date('Y') - $this->birthYear;
    }

    /**
     * Tính điểm trung bình 3 môn (làm tròn 2 chữ số).
     * Tái sử dụng getTotalScore().
     * @return float
     */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /**
     * Xếp loại dựa trên điểm trung bình (gọi lại getAverage()).
     * @return string
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        }
        return "Yếu";
    }

    /**
     * Kiểm tra sinh viên có đạt học bổng hay không.
     * Công thức: điểm trung bình >= 8.0 và không có môn nào dưới 6.5.
     * @return bool
     */
    public function getScholarship(): bool
    {
        $minScore = min($this->scoreHtml, $this->scoreCss, $this->scorePhp);

        return $this->getAverage() >= 8.0 && $minScore >= 6.5;
    }

    /**
     * Hiển thị thông tin sinh viên trên 1 dòng <tr> của bảng.
     * @return void
     */
    public function showInfo(): void
    {
        $scholarship = $this->getScholarship()
            ? "<span class='badge bg-success'>Có</span>"
            : "<span class='badge bg-secondary'>Không</span>";

        $id   = htmlspecialchars($this->studentId);
        $name = htmlspecialchars($this->fullName);
        $gender = htmlspecialchars($this->gender);

        echo "
            <tr>
                <td>{$id}</td>
                <td>{$name}</td>
                <td>{$gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$this->getTotalScore()}</td>
                <td>{$this->getAverage()}</td>
                <td>{$this->getRank()}</td>
                <!-- <td class='text-center'>{$scholarship}</td> -->
            </tr>
        ";
    }
}