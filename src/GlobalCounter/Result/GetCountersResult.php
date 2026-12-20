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

namespace Gs2\GlobalCounter\Result;

use Gs2\Core\Model\IResult;
use Gs2\GlobalCounter\Model\Counter;

/**
 * Result of getCounters: Get Global Counters for several targets at once
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounters
 */
class GetCountersResult implements IResult {
    /** @var array List of Global Counters, in the same order as the target IDs */
    private $items;

    /** @return array|null List of Global Counters, in the same order as the target IDs */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items List of Global Counters, in the same order as the target IDs */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items List of Global Counters, in the same order as the target IDs
     * @return GetCountersResult
     */
	public function withItems(?array $items): GetCountersResult {
		$this->items = $items;
		return $this;
	}

    public static function fromJson(?array $data): ?GetCountersResult {
        if ($data === null) {
            return null;
        }
        return (new GetCountersResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return Counter::fromJson($item);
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