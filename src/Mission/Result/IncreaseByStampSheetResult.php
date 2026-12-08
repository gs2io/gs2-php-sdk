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

/**
 * Result of increaseByStampSheet: Execute counter addition as an acquire action within a distributed transaction
 *
 * @see https://docs.gs2.io/api_reference/mission/stamp_sheet/#gs2missionincreasecounterbyuserid
 */
class IncreaseByStampSheetResult implements IResult {
    /** @var Counter Counter after counter addition */
    private $item;
    /** @var array List of updated Completion Statuses */
    private $changedCompletes;
    /** @var array List of mission tasks newly completed by this call. Unlike changedCompletes, which holds the whole completion status of each updated mission group, tasks that had already been completed before this call are not included */
    private $newlyCompletedMissionTasks;

    /** @return Counter|null Counter after counter addition */
	public function getItem(): ?Counter {
		return $this->item;
	}

    /** @param Counter|null $item Counter after counter addition */
	public function setItem(?Counter $item) {
		$this->item = $item;
	}

    /**
     * @param Counter|null $item Counter after counter addition
     * @return IncreaseByStampSheetResult
     */
	public function withItem(?Counter $item): IncreaseByStampSheetResult {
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
     * @return IncreaseByStampSheetResult
     */
	public function withChangedCompletes(?array $changedCompletes): IncreaseByStampSheetResult {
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
     * @return IncreaseByStampSheetResult
     */
	public function withNewlyCompletedMissionTasks(?array $newlyCompletedMissionTasks): IncreaseByStampSheetResult {
		$this->newlyCompletedMissionTasks = $newlyCompletedMissionTasks;
		return $this;
	}

    public static function fromJson(?array $data): ?IncreaseByStampSheetResult {
        if ($data === null) {
            return null;
        }
        return (new IncreaseByStampSheetResult())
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
        );
    }
}