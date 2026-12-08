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
use Gs2\Mission\Model\ScopedValue;
use Gs2\Mission\Model\Counter;
use Gs2\Mission\Model\Complete;
use Gs2\Mission\Model\CompletedMissionTask;
use Gs2\Mission\Model\AcquireAction;

/**
 * Result of decreaseCounterByUserId: Decrease counter by User ID
 *
 * @see https://docs.gs2.io/api_reference/mission/sdk/#decreasecounterbyuserid
 */
class DecreaseCounterByUserIdResult implements IResult {
    /** @var Counter Counters decreased */
    private $item;
    /** @var array List of updated Completion Statuses */
    private $changedCompletes;
    /** @var array List of mission tasks newly completed by this call. Unlike changedCompletes, which holds the whole completion status of each updated mission group, tasks that had already been completed before this call are not included */
    private $newlyCompletedMissionTasks;
    /** @var array Acquire actions that revert this subtraction (adds back the smallest amount actually subtracted across the scopes, so that no scope gets back more than it lost). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Counter|null Counters decreased */
	public function getItem(): ?Counter {
		return $this->item;
	}

    /** @param Counter|null $item Counters decreased */
	public function setItem(?Counter $item) {
		$this->item = $item;
	}

    /**
     * @param Counter|null $item Counters decreased
     * @return DecreaseCounterByUserIdResult
     */
	public function withItem(?Counter $item): DecreaseCounterByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null List of updated Completion Statuses */
	public function getChangedCompletes(): ?array {
		return $this->changedCompletes;
	}

    /** @param array|null $changedCompletes List of updated Completion Statuses */
	public function setChangedCompletes(?array $changedCompletes) {
		$this->changedCompletes = $changedCompletes;
	}

    /**
     * @param array|null $changedCompletes List of updated Completion Statuses
     * @return DecreaseCounterByUserIdResult
     */
	public function withChangedCompletes(?array $changedCompletes): DecreaseCounterByUserIdResult {
		$this->changedCompletes = $changedCompletes;
		return $this;
	}

    /** @return array|null List of mission tasks newly completed by this call. Unlike changedCompletes, which holds the whole completion status of each updated mission group, tasks that had already been completed before this call are not included */
	public function getNewlyCompletedMissionTasks(): ?array {
		return $this->newlyCompletedMissionTasks;
	}

    /** @param array|null $newlyCompletedMissionTasks List of mission tasks newly completed by this call. Unlike changedCompletes, which holds the whole completion status of each updated mission group, tasks that had already been completed before this call are not included */
	public function setNewlyCompletedMissionTasks(?array $newlyCompletedMissionTasks) {
		$this->newlyCompletedMissionTasks = $newlyCompletedMissionTasks;
	}

    /**
     * @param array|null $newlyCompletedMissionTasks List of mission tasks newly completed by this call. Unlike changedCompletes, which holds the whole completion status of each updated mission group, tasks that had already been completed before this call are not included
     * @return DecreaseCounterByUserIdResult
     */
	public function withNewlyCompletedMissionTasks(?array $newlyCompletedMissionTasks): DecreaseCounterByUserIdResult {
		$this->newlyCompletedMissionTasks = $newlyCompletedMissionTasks;
		return $this;
	}

    /** @return array|null Acquire actions that revert this subtraction (adds back the smallest amount actually subtracted across the scopes, so that no scope gets back more than it lost). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this subtraction (adds back the smallest amount actually subtracted across the scopes, so that no scope gets back more than it lost). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this subtraction (adds back the smallest amount actually subtracted across the scopes, so that no scope gets back more than it lost). Set only when the user ID is specified
     * @return DecreaseCounterByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DecreaseCounterByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseCounterByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DecreaseCounterByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Counter::fromJson($data['item']) : null)
            ->withChangedCompletes(!array_key_exists('changedCompletes', $data) || $data['changedCompletes'] === null ? null : array_map(
                function ($item) {
                    return Complete::fromJson($item);
                },
                $data['changedCompletes']
            ))
            ->withNewlyCompletedMissionTasks(!array_key_exists('newlyCompletedMissionTasks', $data) || $data['newlyCompletedMissionTasks'] === null ? null : array_map(
                function ($item) {
                    return CompletedMissionTask::fromJson($item);
                },
                $data['newlyCompletedMissionTasks']
            ))
            ->withRevertAcquireActions(!array_key_exists('revertAcquireActions', $data) || $data['revertAcquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['revertAcquireActions']
            ));
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "changedCompletes" => $this->getChangedCompletes() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getChangedCompletes()
            ),
            "newlyCompletedMissionTasks" => $this->getNewlyCompletedMissionTasks() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getNewlyCompletedMissionTasks()
            ),
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}