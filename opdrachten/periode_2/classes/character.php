<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class character {
        private string $naam;
        private int $levens;
        private int $munten;

        public function __construct(string $naam = "", int $levens = 0, int $munten = 0) {
            $this->naam = $naam;
            $this->levens = $levens;
            $this->munten = $munten;
        }

        public function charactergegevens() {
            return "<p>de character {$this->naam} heeft {$this->levens} levens en heeft {$this->munten} munten</p>";
        }
            public function setNaam(string $naam) {
        $this->naam = $naam;
        }
        public function setLevens(int $levens) {
            if ($levens > 0) {
                $this->levens = $levens;
            } else {
                echo "<p>levens moeten meer zijn dan 0</p>";
            }
            $this->levens = $levens;
        }
        public function setMunten(int $munten) {
            $this->munten = $munten;
        }

        public function getNaam(): string {
            return $this->naam;
        }
        
        public function getLevens(): int {
            return $this->levens;
        }

        public function getMunten(): int {
            return $this->munten;
        }

    }
    ?>
</body>
</html>