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
use Gs2\Log\Model\ResourceFlowNode;
use Gs2\Log\Model\ResourceFlowLink;
use Gs2\Log\Model\ResourceFlowTrigger;

/**
 * Result of queryResourceFlow: Resource flow seen from a pivot
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#queryresourceflow
 */
class QueryResourceFlowResult implements IResult {
    /** @var array Nodes of the resource flow */
    private $nodes;
    /** @var array Links of the resource flow */
    private $links;
    /** @var array What progressed with the pivot (such as mission groups completed by a counter), the most first */
    private $triggers;
    /** @var float Recorded acquisition of the pivot (the number of times for a process pivot) */
    private $acquired;
    /** @var float Recorded consumption of the pivot (the number of times for a process pivot) */
    private $consumed;
    /** @var int Number of transactions that moved the pivot */
    private $units;

    /** @return array|null Nodes of the resource flow */
	public function getNodes(): ?array {
		return $this->nodes;
	}

    /** @param array|null $nodes Nodes of the resource flow */
	public function setNodes(?array $nodes) {
		$this->nodes = $nodes;
	}

    /**
     * @param array|null $nodes Nodes of the resource flow
     * @return QueryResourceFlowResult
     */
	public function withNodes(?array $nodes): QueryResourceFlowResult {
		$this->nodes = $nodes;
		return $this;
	}

    /** @return array|null Links of the resource flow */
	public function getLinks(): ?array {
		return $this->links;
	}

    /** @param array|null $links Links of the resource flow */
	public function setLinks(?array $links) {
		$this->links = $links;
	}

    /**
     * @param array|null $links Links of the resource flow
     * @return QueryResourceFlowResult
     */
	public function withLinks(?array $links): QueryResourceFlowResult {
		$this->links = $links;
		return $this;
	}

    /** @return array|null What progressed with the pivot (such as mission groups completed by a counter), the most first */
	public function getTriggers(): ?array {
		return $this->triggers;
	}

    /** @param array|null $triggers What progressed with the pivot (such as mission groups completed by a counter), the most first */
	public function setTriggers(?array $triggers) {
		$this->triggers = $triggers;
	}

    /**
     * @param array|null $triggers What progressed with the pivot (such as mission groups completed by a counter), the most first
     * @return QueryResourceFlowResult
     */
	public function withTriggers(?array $triggers): QueryResourceFlowResult {
		$this->triggers = $triggers;
		return $this;
	}

    /** @return float|null Recorded acquisition of the pivot (the number of times for a process pivot) */
	public function getAcquired(): ?float {
		return $this->acquired;
	}

    /** @param float|null $acquired Recorded acquisition of the pivot (the number of times for a process pivot) */
	public function setAcquired(?float $acquired) {
		$this->acquired = $acquired;
	}

    /**
     * @param float|null $acquired Recorded acquisition of the pivot (the number of times for a process pivot)
     * @return QueryResourceFlowResult
     */
	public function withAcquired(?float $acquired): QueryResourceFlowResult {
		$this->acquired = $acquired;
		return $this;
	}

    /** @return float|null Recorded consumption of the pivot (the number of times for a process pivot) */
	public function getConsumed(): ?float {
		return $this->consumed;
	}

    /** @param float|null $consumed Recorded consumption of the pivot (the number of times for a process pivot) */
	public function setConsumed(?float $consumed) {
		$this->consumed = $consumed;
	}

    /**
     * @param float|null $consumed Recorded consumption of the pivot (the number of times for a process pivot)
     * @return QueryResourceFlowResult
     */
	public function withConsumed(?float $consumed): QueryResourceFlowResult {
		$this->consumed = $consumed;
		return $this;
	}

    /** @return int|null Number of transactions that moved the pivot */
	public function getUnits(): ?int {
		return $this->units;
	}

    /** @param int|null $units Number of transactions that moved the pivot */
	public function setUnits(?int $units) {
		$this->units = $units;
	}

    /**
     * @param int|null $units Number of transactions that moved the pivot
     * @return QueryResourceFlowResult
     */
	public function withUnits(?int $units): QueryResourceFlowResult {
		$this->units = $units;
		return $this;
	}

    public static function fromJson(?array $data): ?QueryResourceFlowResult {
        if ($data === null) {
            return null;
        }
        return (new QueryResourceFlowResult())
            ->withNodes(!array_key_exists('nodes', $data) || $data['nodes'] === null ? null : array_map(
                function ($item) {
                    return ResourceFlowNode::fromJson($item);
                },
                $data['nodes']
            ))
            ->withLinks(!array_key_exists('links', $data) || $data['links'] === null ? null : array_map(
                function ($item) {
                    return ResourceFlowLink::fromJson($item);
                },
                $data['links']
            ))
            ->withTriggers(!array_key_exists('triggers', $data) || $data['triggers'] === null ? null : array_map(
                function ($item) {
                    return ResourceFlowTrigger::fromJson($item);
                },
                $data['triggers']
            ))
            ->withAcquired(array_key_exists('acquired', $data) && $data['acquired'] !== null ? $data['acquired'] : null)
            ->withConsumed(array_key_exists('consumed', $data) && $data['consumed'] !== null ? $data['consumed'] : null)
            ->withUnits(array_key_exists('units', $data) && $data['units'] !== null ? $data['units'] : null);
    }

    public function toJson(): array {
        return array(
            "nodes" => $this->getNodes() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getNodes()
            ),
            "links" => $this->getLinks() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getLinks()
            ),
            "triggers" => $this->getTriggers() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getTriggers()
            ),
            "acquired" => $this->getAcquired(),
            "consumed" => $this->getConsumed(),
            "units" => $this->getUnits(),
        );
    }
}