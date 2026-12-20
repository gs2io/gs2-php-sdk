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

namespace Gs2\GlobalCounter\Model;

use Gs2\Core\Model\IModel;


/**
 * Counter Reward
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#counterreward
 */
class CounterReward implements IModel {
	/**
     * @var int Threshold
	 */
	private $threshold;
	/**
     * @var array List of Acquire Actions
	 */
	private $acquireActions;
	/**
     * @var int Minimum Contribution
	 */
	private $minimumContribution;
    /** @return int|null Threshold */
	public function getThreshold(): ?int {
		return $this->threshold;
	}
    /** @param int|null $threshold Threshold */
	public function setThreshold(?int $threshold) {
		$this->threshold = $threshold;
	}
    /**
     * @param int|null $threshold Threshold
     * @return CounterReward
     */
	public function withThreshold(?int $threshold): CounterReward {
		$this->threshold = $threshold;
		return $this;
	}
    /** @return array|null List of Acquire Actions */
	public function getAcquireActions(): ?array {
		return $this->acquireActions;
	}
    /** @param array|null $acquireActions List of Acquire Actions */
	public function setAcquireActions(?array $acquireActions) {
		$this->acquireActions = $acquireActions;
	}
    /**
     * @param array|null $acquireActions List of Acquire Actions
     * @return CounterReward
     */
	public function withAcquireActions(?array $acquireActions): CounterReward {
		$this->acquireActions = $acquireActions;
		return $this;
	}
    /** @return int|null Minimum Contribution */
	public function getMinimumContribution(): ?int {
		return $this->minimumContribution;
	}
    /** @param int|null $minimumContribution Minimum Contribution */
	public function setMinimumContribution(?int $minimumContribution) {
		$this->minimumContribution = $minimumContribution;
	}
    /**
     * @param int|null $minimumContribution Minimum Contribution
     * @return CounterReward
     */
	public function withMinimumContribution(?int $minimumContribution): CounterReward {
		$this->minimumContribution = $minimumContribution;
		return $this;
	}

    public static function fromJson(?array $data): ?CounterReward {
        if ($data === null) {
            return null;
        }
        return (new CounterReward())
            ->withThreshold(array_key_exists('threshold', $data) && $data['threshold'] !== null ? $data['threshold'] : null)
            ->withAcquireActions(!array_key_exists('acquireActions', $data) || $data['acquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['acquireActions']
            ))
            ->withMinimumContribution(array_key_exists('minimumContribution', $data) && $data['minimumContribution'] !== null ? $data['minimumContribution'] : null);
    }

    public function toJson(): array {
        return array(
            "threshold" => $this->getThreshold(),
            "acquireActions" => $this->getAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getAcquireActions()
            ),
            "minimumContribution" => $this->getMinimumContribution(),
        );
    }
}