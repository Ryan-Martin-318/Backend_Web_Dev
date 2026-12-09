<?php
    declare(strict_types=1);
    class Event{
        public int $id;
        public string $title;
        public DateTime $date;
        public string $location;
        public string $description;
        public function __construct(int $id, string $title, DateTime $date, string $location, string $description){
            $this->id = $id;
            $this->title = $title;
            $this->date = $date;
            $this->location = $location;
            $this->description = $description;
        }
        public function printDate() {
            $stringDate = $this->date->format('Y-m-d H:i:s');
            return $stringDate;
        }
    }