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
 * Result of setLevelSyncCapacityByStampSheet: Set the number of Level Sync slots as an acquire action
 *
 * @see https://docs.gs2.io/api_reference/experience/stamp_sheet/#gs2experiencesetlevelsynccapacitybyuserid
 */
class SetLevelSyncCapacityByStampSheetResult implements IResult {
    /** @var LevelSync Level Sync after update */
    private $item;
    /** @var LevelSync Level Sync before update */
    private $old;
    /** @var ExperienceModel Experience Model */
    private $experienceModel;

    /** @return LevelSync|null Level Sync after update */
	public function getItem(): ?LevelSync {
		return $this->item;
	}

    /** @param LevelSync|null $item Level Sync after update */
	public function setItem(?LevelSync $item) {
		$this->item = $item;
	}

    /**
     * @param LevelSync|null $item Level Sync after update
     * @return SetLevelSyncCapacityByStampSheetResult
     */
	public function withItem(?LevelSync $item): SetLevelSyncCapacityByStampSheetResult {
		$this->item = $item;
		return $this;
	}

    /** @return LevelSync|null Level Sync before update */
	public function getOld(): ?LevelSync {
		return $this->old;
	}

    /** @param LevelSync|null $old Level Sync before update */
	public function setOld(?LevelSync $old) {
		$this->old = $old;
	}

    /**
     * @param LevelSync|null $old Level Sync before update
     * @return SetLevelSyncCapacityByStampSheetResult
     */
	public function withOld(?LevelSync $old): SetLevelSyncCapacityByStampSheetResult {
		$this->old = $old;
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
     * @return SetLevelSyncCapacityByStampSheetResult
     */
	public function withExperienceModel(?ExperienceModel $experienceModel): SetLevelSyncCapacityByStampSheetResult {
		$this->experienceModel = $experienceModel;
		return $this;
	}

    public static function fromJson(?array $data): ?SetLevelSyncCapacityByStampSheetResult {
        if ($data === null) {
            return null;
        }
        return (new SetLevelSyncCapacityByStampSheetResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? LevelSync::fromJson($data['item']) : null)
            ->withOld(array_key_exists('old', $data) && $data['old'] !== null ? LevelSync::fromJson($data['old']) : null)
            ->withExperienceModel(array_key_exists('experienceModel', $data) && $data['experienceModel'] !== null ? ExperienceModel::fromJson($data['experienceModel']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "old" => $this->getOld() !== null ? $this->getOld()->toJson() : null,
            "experienceModel" => $this->getExperienceModel() !== null ? $this->getExperienceModel()->toJson() : null,
        );
    }
}