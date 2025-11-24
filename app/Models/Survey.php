<?php

class Survey
{
    private $surveysFile;
    private $responsesFile;
    private $surveys;
    private $responses;

    public function __construct()
    {
        $dataDir = __DIR__ . '/../../data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        $this->surveysFile = $dataDir . '/surveys.json';
        $this->responsesFile = $dataDir . '/responses.json';

        $this->surveys = file_exists($this->surveysFile) ? json_decode(file_get_contents($this->surveysFile), true) : [];
        $this->responses = file_exists($this->responsesFile) ? json_decode(file_get_contents($this->responsesFile), true) : [];
    }

    private function saveSurveys()
    {
        file_put_contents($this->surveysFile, json_encode($this->surveys, JSON_PRETTY_PRINT));
    }

    private function saveResponses()
    {
        file_put_contents($this->responsesFile, json_encode($this->responses, JSON_PRETTY_PRINT));
    }

    public function getAllSurveys()
    {
        return $this->surveys;
    }

    public function getSurveyById($id)
    {
        foreach ($this->surveys as $survey) {
            if ($survey['id'] === $id) {
                return $survey;
            }
        }
        return null;
    }

    public function addSurvey($title, $questions)
    {
        $newSurvey = [
            'id' => uniqid('survey_'),
            'title' => $title,
            'questions' => []
        ];

        foreach ($questions as $q) {
            if (!empty($q['text']) && !empty($q['options'])) {
                $options = array_map('trim', explode(',', $q['options']));
                $newSurvey['questions'][] = [
                    'id' => uniqid('q_'),
                    'text' => $q['text'],
                    'options' => array_filter($options) // Remove empty options
                ];
            }
        }
        
        if (!empty($newSurvey['questions'])) {
            $this->surveys[] = $newSurvey;
            $this->saveSurveys();
        }
    }

    public function addResponse($surveyId, $answers)
    {
        $this->responses[] = [
            'response_id' => uniqid('resp_'),
            'survey_id' => $surveyId,
            'answers' => $answers
        ];
        $this->saveResponses();
    }

    public function getResults($surveyId)
    {
        $survey = $this->getSurveyById($surveyId);
        if (!$survey) return null;

        $results = [];
        // Initialize results structure
        foreach ($survey['questions'] as $question) {
            $results[$question['id']] = array_fill_keys($question['options'], 0);
            $results[$question['id']]['total_votes'] = 0;
        }

        foreach ($this->responses as $response) {
            if ($response['survey_id'] === $surveyId) {
                foreach ($response['answers'] as $qId => $answer) {
                    if (isset($results[$qId][$answer])) {
                        $results[$qId][$answer]++;
                        $results[$qId]['total_votes']++;
                    }
                }
            }
        }
        return $results;
    }
}