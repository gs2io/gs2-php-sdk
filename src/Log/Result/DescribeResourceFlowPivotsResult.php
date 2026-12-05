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

namespace Gs2\Log\Result;

use Gs2\Core\Model\IResult;
use Gs2\Log\Model\ResourceFlowPivot;

/**
 * Result of describeResourceFlowPivots: List the pivots of the resource flow
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#describeresourceflowpivots
 */
class DescribeResourceFlowPivotsResult implements IResult {
    /** @var array Pivots of the resource flow, the most moved first */
    private $items;

    /** @return array|null Pivots of the resource flow, the most moved first */
	public function getItems(): ?array {
		return $this->items;
	}

    /** @param array|null $items Pivots of the resource flow, the most moved first */
	public function setItems(?array $items) {
		$this->items = $items;
	}

    /**
     * @param array|null $items Pivots of the resource flow, the most moved first
     * @return DescribeResourceFlowPivotsResult
     */
	public function withItems(?array $items): DescribeResourceFlowPivotsResult {
		$this->items = $items;
		return $this;
	}

    public static function fromJson(?array $data): ?DescribeResourceFlowPivotsResult {
        if ($data === null) {
            return null;
        }
        return (new DescribeResourceFlowPivotsResult())
            ->withItems(!array_key_exists('items', $data) || $data['items'] === null ? null : array_map(
                function ($item) {
                    return ResourceFlowPivot::fromJson($item);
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