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
 * Request for describeResourceFlowPivots: List the pivots of the resource flow
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#describeresourceflowpivots
 */
class DescribeResourceFlowPivotsRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var int Start of the period (aggregated by UTC day) */
    private $begin;
    /** @var int End of the period (aggregated by UTC day) */
    private $end;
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
     * @return DescribeResourceFlowPivotsRequest
     */
	public function withNamespaceName(?string $namespaceName): DescribeResourceFlowPivotsRequest {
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
     * @return DescribeResourceFlowPivotsRequest
     */
	public function withBegin(?int $begin): DescribeResourceFlowPivotsRequest {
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
     * @return DescribeResourceFlowPivotsRequest
     */
	public function withEnd(?int $end): DescribeResourceFlowPivotsRequest {
		$this->end = $end;
		return $this;
	}

    public static function fromJson(?array $data): ?DescribeResourceFlowPivotsRequest {
        if ($data === null) {
            return null;
        }
        return (new DescribeResourceFlowPivotsRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withBegin(array_key_exists('begin', $data) && $data['begin'] !== null ? $data['begin'] : null)
            ->withEnd(array_key_exists('end', $data) && $data['end'] !== null ? $data['end'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "begin" => $this->getBegin(),
            "end" => $this->getEnd(),
        );
    }
}