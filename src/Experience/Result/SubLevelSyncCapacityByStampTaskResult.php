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

namespace Gs2\Experience\Result;

use Gs2\Core\Model\IResult;
use Gs2\Experience\Model\LevelSync;
use Gs2\Experience\Model\Threshold;
use Gs2\Experience\Model\LevelSyncSetting;
use Gs2\Experience\Model\AcquireActionRate;
use Gs2\Experience\Model\ExperienceModel;

/**
 * Result of subLevelSyncCapacityByStampTask: Subtract Level Sync slots as a consume action
 *
 * @see https://docs.gs2.io/api_reference/experience/stamp_sheet/#gs2experiencesublevelsynccapacitybyuserid
 */
class SubLevelSyncCapacityByStampTaskResult implements IResult {
    /** @var LevelSync Level Sync after subtracting slots */
    private $item;
    /** @var ExperienceModel Experience Model */
    private $experienceModel;
    /** @var string Context recording the execution results of Consume Actions */
    private $newContextStack;

    /** @return LevelSync|null Level Sync after subtracting slots */
	public function getItem(): ?LevelSync {
		return $this->item;
	}

    /** @param LevelSync|null $item Level Sync after subtracting slots */
	public function setItem(?LevelSync $item) {
		$this->item = $item;
	}

    /**
     * @param LevelSync|null $item Level Sync after subtracting slots
     * @return SubLevelSyncCapacityByStampTaskResult
     */
	public function withItem(?LevelSync $item): SubLevelSyncCapacityByStampTaskResult {
		$this->item = $item;
		return $this;
	}

    /** @return ExperienceModel|null Experience Model */
	public function getExperienceModel(): ?ExperienceModel {
		return $this->experienceModel;
	}

    /** @param ExperienceModel|null $experienceModel Experience Model */
	public function setExperienceModel(?ExperienceModel $experienceModel) {
		$this->experienceModel = $experienceModel;
	}

    /**
     * @param ExperienceModel|null $experienceModel Experience Model
     * @return SubLevelSyncCapacityByStampTaskResult
     */
	public function withExperienceModel(?ExperienceModel $experienceModel): SubLevelSyncCapacityByStampTaskResult {
		$this->experienceModel = $experienceModel;
		return $this;
	}

    /** @return string|null Context recording the execution results of Consume Actions */
	public function getNewContextStack(): ?string {
		return $this->newContextStack;
	}

    /** @param string|null $newContextStack Context recording the execution results of Consume Actions */
	public function setNewContextStack(?string $newContextStack) {
		$this->newContextStack = $newContextStack;
	}

    /**
     * @param string|null $newContextStack Context recording the execution results of Consume Actions
     * @return SubLevelSyncCapacityByStampTaskResult
     */
	public function withNewContextStack(?string $newContextStack): SubLevelSyncCapacityByStampTaskResult {
		$this->newContextStack = $newContextStack;
		return $this;
	}

    public static function fromJson(?array $data): ?SubLevelSyncCapacityByStampTaskResult {
        if ($data === null) {
            return null;
        }
        return (new SubLevelSyncCapacityByStampTaskResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? LevelSync::fromJson($data['item']) : null)
            ->withExperienceModel(array_key_exists('experienceModel', $data) && $data['experienceModel'] !== null ? ExperienceModel::fromJson($data['experienceModel']) : null)
            ->withNewContextStack(array_key_exists('newContextStack', $data) && $data['newContextStack'] !== null ? $data['newContextStack'] : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "experienceModel" => $this->getExperienceModel() !== null ? $this->getExperienceModel()->toJson() : null,
            "newContextStack" => $this->getNewContextStack(),
        );
    }
}