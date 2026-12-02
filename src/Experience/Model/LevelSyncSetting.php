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

namespace Gs2\Experience\Model;

use Gs2\Core\Model\IModel;


/**
 * Level Sync Setting
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#levelsyncsetting
 */
class LevelSyncSetting implements IModel {
	/**
     * @var int Source Count
	 */
	private $sourceCount;
	/**
     * @var int Initial Capacity
	 */
	private $initialCapacity;
	/**
     * @var int Max Capacity
	 */
	private $maxCapacity;
	/**
     * @var string Exceed Rank Cap
	 */
	private $exceedRankCap;
    /** @return int|null Source Count */
	public function getSourceCount(): ?int {
		return $this->sourceCount;
	}
    /** @param int|null $sourceCount Source Count */
	public function setSourceCount(?int $sourceCount) {
		$this->sourceCount = $sourceCount;
	}
    /**
     * @param int|null $sourceCount Source Count
     * @return LevelSyncSetting
     */
	public function withSourceCount(?int $sourceCount): LevelSyncSetting {
		$this->sourceCount = $sourceCount;
		return $this;
	}
    /** @return int|null Initial Capacity */
	public function getInitialCapacity(): ?int {
		return $this->initialCapacity;
	}
    /** @param int|null $initialCapacity Initial Capacity */
	public function setInitialCapacity(?int $initialCapacity) {
		$this->initialCapacity = $initialCapacity;
	}
    /**
     * @param int|null $initialCapacity Initial Capacity
     * @return LevelSyncSetting
     */
	public function withInitialCapacity(?int $initialCapacity): LevelSyncSetting {
		$this->initialCapacity = $initialCapacity;
		return $this;
	}
    /** @return int|null Max Capacity */
	public function getMaxCapacity(): ?int {
		return $this->maxCapacity;
	}
    /** @param int|null $maxCapacity Max Capacity */
	public function setMaxCapacity(?int $maxCapacity) {
		$this->maxCapacity = $maxCapacity;
	}
    /**
     * @param int|null $maxCapacity Max Capacity
     * @return LevelSyncSetting
     */
	public function withMaxCapacity(?int $maxCapacity): LevelSyncSetting {
		$this->maxCapacity = $maxCapacity;
		return $this;
	}
    /** @return string|null Exceed Rank Cap */
	public function getExceedRankCap(): ?string {
		return $this->exceedRankCap;
	}
    /** @param string|null $exceedRankCap Exceed Rank Cap */
	public function setExceedRankCap(?string $exceedRankCap) {
		$this->exceedRankCap = $exceedRankCap;
	}
    /**
     * @param string|null $exceedRankCap Exceed Rank Cap
     * @return LevelSyncSetting
     */
	public function withExceedRankCap(?string $exceedRankCap): LevelSyncSetting {
		$this->exceedRankCap = $exceedRankCap;
		return $this;
	}

    public static function fromJson(?array $data): ?LevelSyncSetting {
        if ($data === null) {
            return null;
        }
        return (new LevelSyncSetting())
            ->withSourceCount(array_key_exists('sourceCount', $data) && $data['sourceCount'] !== null ? $data['sourceCount'] : null)
            ->withInitialCapacity(array_key_exists('initialCapacity', $data) && $data['initialCapacity'] !== null ? $data['initialCapacity'] : null)
            ->withMaxCapacity(array_key_exists('maxCapacity', $data) && $data['maxCapacity'] !== null ? $data['maxCapacity'] : null)
            ->withExceedRankCap(array_key_exists('exceedRankCap', $data) && $data['exceedRankCap'] !== null ? $data['exceedRankCap'] : null);
    }

    public function toJson(): array {
        return array(
            "sourceCount" => $this->getSourceCount(),
            "initialCapacity" => $this->getInitialCapacity(),
            "maxCapacity" => $this->getMaxCapacity(),
            "exceedRankCap" => $this->getExceedRankCap(),
        );
    }
}