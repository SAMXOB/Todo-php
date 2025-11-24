<?php

class Event
{
    private $dataFile;
    private $events;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/events.json';
        if (!file_exists($this->dataFile)) {
            if (!is_dir(__DIR__ . '/../../data')) {
                mkdir(__DIR__ . '/../../data', 0777, true);
            }
            file_put_contents($this->dataFile, json_encode([]));
        }
        $this->events = json_decode(file_get_contents($this->dataFile), true);
    }

    private function save()
    {
        file_put_contents($this->dataFile, json_encode(array_values($this->events), JSON_PRETTY_PRINT));
    }

    public function getEventsByMonth($year, $month)
    {
        $monthlyEvents = [];
        foreach ($this->events as $event) {
            if (date('Y-m', strtotime($event['date'])) == sprintf('%d-%02d', $year, $month)) {
                $day = date('j', strtotime($event['date']));
                if (!isset($monthlyEvents[$day])) {
                    $monthlyEvents[$day] = [];
                }
                $monthlyEvents[$day][] = $event;
            }
        }
        return $monthlyEvents;
    }

    public function getEventById($id)
    {
        foreach ($this->events as $event) {
            if ($event['id'] === $id) {
                return $event;
            }
        }
        return null;
    }

    public function add($title, $description, $date, $time)
    {
        $newId = uniqid();
        $this->events[] = [
            'id' => $newId,
            'title' => $title,
            'description' => $description,
            'date' => $date,
            'time' => $time
        ];
        $this->save();
    }

    public function update($id, $title, $description, $date, $time)
    {
        foreach ($this->events as &$event) {
            if ($event['id'] === $id) {
                $event = array_merge($event, compact('title', 'description', 'date', 'time'));
                $this->save();
                return true;
            }
        }
        return false;
    }

    public function delete($id)
    {
        $this->events = array_filter($this->events, fn($e) => $e['id'] !== $id);
        $this->save();
    }
}