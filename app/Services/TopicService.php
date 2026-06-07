<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\Topic;

class TopicService
{
    public function create(Classroom $classroom, array $data): Topic
    {
        $maxOrder = $classroom->topics()->max('order_index') ?? -1;

        return Topic::create([
            'class_id' => $classroom->id,
            'name' => $data['name'],
            'order_index' => $maxOrder + 1,
        ]);
    }

    public function update(Topic $topic, array $data): Topic
    {
        $topic->update($data);
        return $topic->fresh();
    }

    public function delete(Topic $topic): void
    {
        $topic->delete();
    }

    /**
     * Reorder topics by array of IDs.
     */
    public function reorder(array $topicIds): void
    {
        foreach ($topicIds as $index => $id) {
            Topic::where('id', $id)->update(['order_index' => $index]);
        }
    }
}
