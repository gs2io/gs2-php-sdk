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

namespace Gs2\Log\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for queryResourceFlow: Resource flow seen from a pivot
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#queryresourceflow
 */
class QueryResourceFlowRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var int Start of the period (aggregated by UTC day) */
    private $begin;
    /** @var int End of the period (aggregated by UTC day) */
    private $end;
    /** @var string Kind of the pivot */
    private $pivotType;
    /** @var string Key of the pivot (from DescribeResourceFlowPivots) */
    private $pivotKey;
    /** @var int Maximum number of nodes in a column. Smaller resources and processes are folded into their common key */
    private $maxNodesPerColumn;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return QueryResourceFlowRequest
     */
	public function withNamespaceName(?string $namespaceName): QueryResourceFlowRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return int|null Start of the period (aggregated by UTC day) */
	public function getBegin(): ?int {
		return $this->begin;
	}
    /** @param int|null $begin Start of the period (aggregated by UTC day) */
	public function setBegin(?int $begin) {
		$this->begin = $begin;
	}
    /**
     * @param int|null $begin Start of the period (aggregated by UTC day)
     * @return QueryResourceFlowRequest
     */
	public function withBegin(?int $begin): QueryResourceFlowRequest {
		$this->begin = $begin;
		return $this;
	}
    /** @return int|null End of the period (aggregated by UTC day) */
	public function getEnd(): ?int {
		return $this->end;
	}
    /** @param int|null $end End of the period (aggregated by UTC day) */
	public function setEnd(?int $end) {
		$this->end = $end;
	}
    /**
     * @param int|null $end End of the period (aggregated by UTC day)
     * @return QueryResourceFlowRequest
     */
	public function withEnd(?int $end): QueryResourceFlowRequest {
		$this->end = $end;
		return $this;
	}
    /** @return string|null Kind of the pivot */
	public function getPivotType(): ?string {
		return $this->pivotType;
	}
    /** @param string|null $pivotType Kind of the pivot */
	public function setPivotType(?string $pivotType) {
		$this->pivotType = $pivotType;
	}
    /**
     * @param string|null $pivotType Kind of the pivot
     * @return QueryResourceFlowRequest
     */
	public function withPivotType(?string $pivotType): QueryResourceFlowRequest {
		$this->pivotType = $pivotType;
		return $this;
	}
    /** @return string|null Key of the pivot (from DescribeResourceFlowPivots) */
	public function getPivotKey(): ?string {
		return $this->pivotKey;
	}
    /** @param string|null $pivotKey Key of the pivot (from DescribeResourceFlowPivots) */
	public function setPivotKey(?string $pivotKey) {
		$this->pivotKey = $pivotKey;
	}
    /**
     * @param string|null $pivotKey Key of the pivot (from DescribeResourceFlowPivots)
     * @return QueryResourceFlowRequest
     */
	public function withPivotKey(?string $pivotKey): QueryResourceFlowRequest {
		$this->pivotKey = $pivotKey;
		return $this;
	}
    /** @return int|null Maximum number of nodes in a column. Smaller resources and processes are folded into their common key */
	public function getMaxNodesPerColumn(): ?int {
		return $this->maxNodesPerColumn;
	}
    /** @param int|null $maxNodesPerColumn Maximum number of nodes in a column. Smaller resources and processes are folded into their common key */
	public function setMaxNodesPerColumn(?int $maxNodesPerColumn) {
		$this->maxNodesPerColumn = $maxNodesPerColumn;
	}
    /**
     * @param int|null $maxNodesPerColumn Maximum number of nodes in a column. Smaller resources and processes are folded into their common key
     * @return QueryResourceFlowRequest
     */
	public function withMaxNodesPerColumn(?int $maxNodesPerColumn): QueryResourceFlowRequest {
		$this->maxNodesPerColumn = $maxNodesPerColumn;
		return $this;
	}

    public static function fromJson(?array $data): ?QueryResourceFlowRequest {
        if ($data === null) {
            return null;
        }
        return (new QueryResourceFlowRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withBegin(array_key_exists('begin', $data) && $data['begin'] !== null ? $data['begin'] : null)
            ->withEnd(array_key_exists('end', $data) && $data['end'] !== null ? $data['end'] : null)
            ->withPivotType(array_key_exists('pivotType', $data) && $data['pivotType'] !== null ? $data['pivotType'] : null)
            ->withPivotKey(array_key_exists('pivotKey', $data) && $data['pivotKey'] !== null ? $data['pivotKey'] : null)
            ->withMaxNodesPerColumn(array_key_exists('maxNodesPerColumn', $data) && $data['maxNodesPerColumn'] !== null ? $data['maxNodesPerColumn'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "begin" => $this->getBegin(),
            "end" => $this->getEnd(),
            "pivotType" => $this->getPivotType(),
            "pivotKey" => $this->getPivotKey(),
            "maxNodesPerColumn" => $this->getMaxNodesPerColumn(),
        );
    }
}