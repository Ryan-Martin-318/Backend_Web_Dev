<?php
    class Event{
        public static int $count = 0;
        public int $id;
        public string $title;
        public DateTime $date;
        public string $location;
        public string $description;
        function __construct(string $title, DateTime $date, string $location, string $description){
            $id = self::$count++;
            $this->title = $title;
            $this->date = $date;
            $this->location = $location;
            $this->description = $description;
        }
        function printDate() {
            $stringDate = $this->date->format('Y-m-d H:i:s');
            return $stringDate;
        }
    }