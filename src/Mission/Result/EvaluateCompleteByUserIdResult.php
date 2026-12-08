<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Mission\Result;

use Gs2\Core\Model\IResult;
use Gs2\Mission\Model\Complete;
use Gs2\Mission\Model\CompletedMissionTask;

/**
 * Result of evaluateCompleteByUserId: Re-evaluate Completion Status by User ID
 *
 * @see https://docs.gs2.io/api_reference/mission/sdk/#evaluatecompletebyuserid
 */
class EvaluateCompleteByUserIdResult implements IResult {
    /** @var Complete Completion Status updated */
    private $item;
    /** @var array List of mission tasks newly completed by this re-evaluation. Tasks that had already been completed before this call are not included */
    private $newlyCompletedMissionTasks;

    /** @return Complete|null Completion Status updated */
	public function getItem(): ?Complete {
		return $this->item;
	}

    /** @param Complete|null $item Completion Status updated */
	public function setItem(?Complete $item) {
		$this->item = $item;
	}

    /**
     * @param Complete|null $item Completion Status updated
     * @return EvaluateCompleteByUserIdResult
     */
	public function withItem(?Complete $item): EvaluateCompleteByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null List of mission tasks newly completed by this re-evaluation. Tasks that had already been completed before this call are not included */
	public function getNewlyCompletedMissionTasks(): ?array {
		return $this->newlyCompletedMissionTasks;
	}

    /** @param array|null $newlyCompletedMissionTasks List of mission tasks newly completed by this re-evaluation. Tasks that had already been completed before this call are not included */
	public function setNewlyCompletedMissionTasks(?array $newlyCompletedMissionTasks) {
		$this->newlyCompletedMissionTasks = $newlyCompletedMissionTasks;
	}

    /**
     * @param array|null $newlyCompletedMissionTasks List of mission tasks newly completed by this re-evaluation. Tasks that had already been completed before this call are not included
     * @return EvaluateCompleteByUserIdResult
     */
	public function withNewlyCompletedMissionTasks(?array $newlyCompletedMissionTasks): EvaluateCompleteByUserIdResult {
		$this->newlyCompletedMissionTasks = $newlyCompletedMissionTasks;
		return $this;
	}

    public static function fromJson(?array $data): ?EvaluateCompleteByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new EvaluateCompleteByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Complete::fromJson($data['item']) : null)
            ->withNewlyCompletedMissionTasks(!array_key_exists('newlyCompletedMissionTasks', $data) || $data['newlyCompletedMissionTasks'] === null ? null : array_map(
                function ($item) {
                    return CompletedMissionTask::fromJson($item);
                },
                $data['newlyCompletedMissionTasks']
            ));
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "newlyCompletedMissionTasks" => $this->getNewlyCompletedMissionTasks() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getNewlyCompletedMissionTasks()
            ),
        );
    }
}