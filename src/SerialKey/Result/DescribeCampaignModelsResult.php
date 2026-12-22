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

namespace Gs2\SerialKey\Result;

use Gs2\Core\Model\IResult;
use Gs2\SerialKey\Model\AcquireAction;
use Gs2\SerialKey\Model\CampaignModel;

/**
 * Result of describeCampaignModels: List Campaign Models
 *
 * @see https://docs.gs2.io/api_reference/serial_key/sdk/#describecampaignmodels
 */
class DescribeCampaignModelsResult implements IResult {
    /** @var array List of Campaign Model */
    private $items;

    /** @return array|null List of Campaign Model */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items List of Campaign Model */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items List of Campaign Model
     * @return DescribeCampaignModelsResult
     */
	public function withItems(?array $items): DescribeCampaignModelsResult {
		$this->items = $items;
		return $this;
	}

    public static function fromJson(?array $data): ?DescribeCampaignModelsResult {
        if ($data === null) {
            return null;
        }
        return (new DescribeCampaignModelsResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return CampaignModel::fromJson($item);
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