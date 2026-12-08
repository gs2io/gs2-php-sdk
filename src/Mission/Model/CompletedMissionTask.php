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

namespace Gs2\Mission\Model;

use Gs2\Core\Model\IModel;


/**
 * Completed Mission Task
 *
 * @see https://docs.gs2.io/api_reference/mission/sdk/#completedmissiontask
 */
class CompletedMissionTask implements IModel {
	/**
     * @var string Mission Group Name
	 */
	private $missionGroupName;
	/**
     * @var string Task Name
	 */
	private $missionTaskName;
    /** @return string|null Mission Group Name */
	public function getMissionGroupName(): ?string {
		return $this->missionGroupName;
	}
    /** @param string|null $missionGroupName Mission Group Name */
	public function setMissionGroupName(?string $missionGroupName) {
		$this->missionGroupName = $missionGroupName;
	}
    /**
     * @param string|null $missionGroupName Mission Group Name
     * @return CompletedMissionTask
     */
	public function withMissionGroupName(?string $missionGroupName): CompletedMissionTask {
		$this->missionGroupName = $missionGroupName;
		return $this;
	}
    /** @return string|null Task Name */
	public function getMissionTaskName(): ?string {
		return $this->missionTaskName;
	}
    /** @param string|null $missionTaskName Task Name */
	public function setMissionTaskName(?string $missionTaskName) {
		$this->missionTaskName = $missionTaskName;
	}
    /**
     * @param string|null $missionTaskName Task Name
     * @return CompletedMissionTask
     */
	public function withMissionTaskName(?string $missionTaskName): CompletedMissionTask {
		$this->missionTaskName = $missionTaskName;
		return $this;
	}

    public static function fromJson(?array $data): ?CompletedMissionTask {
        if ($data === null) {
            return null;
        }
        return (new CompletedMissionTask())
            ->withMissionGroupName(array_key_exists('missionGroupName', $data) && $data['missionGroupName'] !== null ? $data['missionGroupName'] : null)
            ->withMissionTaskName(array_key_exists('missionTaskName', $data) && $data['missionTaskName'] !== null ? $data['missionTaskName'] : null);
    }

    public function toJson(): array {
        return array(
            "missionGroupName" => $this->getMissionGroupName(),
            "missionTaskName" => $this->getMissionTaskName(),
        );
    }
}