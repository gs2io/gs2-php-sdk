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
use Gs2\Experience\Model\Threshold;
use Gs2\Experience\Model\LevelSyncSetting;
use Gs2\Experience\Model\AcquireActionRate;
use Gs2\Experience\Model\ExperienceModel;

/**
 * Result of describeExperienceModels: List Experience Models
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#describeexperiencemodels
 */
class DescribeExperienceModelsResult implements IResult {
    /** @var array List of Experience Model */
    private $items;

    /** @return array|null List of Experience Model */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items List of Experience Model */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items List of Experience Model
     * @return DescribeExperienceModelsResult
     */
	public function withItems(?array $items): DescribeExperienceModelsResult {
		$this->items = $items;
		return $this;
	}

    public static function fromJson(?array $data): ?DescribeExperienceModelsResult {
        if ($data === null) {
            return null;
        }
        return (new DescribeExperienceModelsResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return ExperienceModel::fromJson($item);
                },
                $data['items']
            ));
    }

    public function toJson(): array {
        return array(
            "items" => $this->getItems() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getItems()
            ),
        );
    }
}