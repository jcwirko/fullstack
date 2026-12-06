<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Factories\V1\QuizFactory;
use App\Models\Quiz;
use App\Services\V1\QuizService;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(QuizFactory $factory, QuizService $service): void
    {
        if (! Quiz::query()->where('title', 'AI Development Fundamentals')->exists()) {
            $service->create($factory->make(['title' => 'AI Development Fundamentals', 'questions' => [
                ['text' => 'What is overfitting?', 'explanation' => 'A model memorizes training examples and generalizes poorly.', 'options' => [['text' => 'Memorizing training data instead of generalizing', 'is_correct' => true], ['text' => 'Learning patterns that generalize', 'is_correct' => false], ['text' => 'Having too little model capacity', 'is_correct' => false]]],
                ['text' => 'Which data should guide hyperparameter selection?', 'explanation' => 'Validation data guides tuning; the test set remains independent.', 'options' => [['text' => 'Validation set', 'is_correct' => true], ['text' => 'Test set after every training step', 'is_correct' => false], ['text' => 'Production credentials', 'is_correct' => false]]],
                ['text' => 'What does supervised learning require?', 'explanation' => 'Supervised learning uses labeled examples to map inputs to outputs.', 'options' => [['text' => 'Labeled examples', 'is_correct' => true], ['text' => 'Only unlabeled examples', 'is_correct' => false], ['text' => 'No training data', 'is_correct' => false]]],
                ['text' => 'Why normalize numeric features?', 'explanation' => 'Scaling prevents large numeric ranges from dominating many learning algorithms.', 'options' => [['text' => 'To put features on comparable scales', 'is_correct' => true], ['text' => 'To guarantee perfect accuracy', 'is_correct' => false], ['text' => 'To remove the need for validation', 'is_correct' => false]]],
                ['text' => 'What is data leakage?', 'explanation' => 'Information unavailable at prediction time contaminates training or evaluation.', 'options' => [['text' => 'Using information unavailable at inference', 'is_correct' => true], ['text' => 'Encrypting a dataset', 'is_correct' => false], ['text' => 'Using a validation split', 'is_correct' => false]]],
            ]]));
        }
        if (! Quiz::query()->where('title', 'Building Reliable AI Applications')->exists()) {
            $service->create($factory->make(['title' => 'Building Reliable AI Applications', 'questions' => [
                ['text' => 'What does retrieval augmented generation provide?', 'explanation' => 'Retrieval supplies relevant external context to a generative model.', 'options' => [['text' => 'Relevant external context', 'is_correct' => true], ['text' => 'Guaranteed factual answers', 'is_correct' => false], ['text' => 'A replacement for all evaluation', 'is_correct' => false]]],
                ['text' => 'How should API secrets be stored?', 'explanation' => 'Secrets belong in protected environment configuration or a secret manager.', 'options' => [['text' => 'In protected configuration or a secret manager', 'is_correct' => true], ['text' => 'Inside prompts', 'is_correct' => false], ['text' => 'In a public repository', 'is_correct' => false]]],
                ['text' => 'What is prompt injection?', 'explanation' => 'Untrusted content can attempt to override the intended instructions.', 'options' => [['text' => 'Untrusted content attempting to override instructions', 'is_correct' => true], ['text' => 'A model training optimization', 'is_correct' => false], ['text' => 'A database index', 'is_correct' => false]]],
                ['text' => 'Why evaluate an AI feature on representative examples?', 'explanation' => 'Representative evaluations detect regressions in the actual use case.', 'options' => [['text' => 'To detect quality regressions', 'is_correct' => true], ['text' => 'To eliminate every possible error', 'is_correct' => false], ['text' => 'To avoid monitoring', 'is_correct' => false]]],
                ['text' => 'What is an embedding?', 'explanation' => 'An embedding encodes semantic information as a numeric vector.', 'options' => [['text' => 'A numeric vector representing meaning', 'is_correct' => true], ['text' => 'An API password', 'is_correct' => false], ['text' => 'An email notification', 'is_correct' => false]]],
            ]]));
        }
    }
}
