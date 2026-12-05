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

namespace Gs2\Log\Model;

use Gs2\Core\Model\IModel;


/**
 * Resource Flow Pivot
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#resourceflowpivot
 */
class ResourceFlowPivot implements IModel {
	/**
     * @var string Kind of the pivot
	 */
	private $pivotType;
	/**
     * @var string Key of the pivot (a resource key or its prefix, or a process key or its prefix)
	 */
	private $key;
	/**
     * @var int Number of transactions that moved the pivot in the period
	 */
	private $units;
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
     * @return ResourceFlowPivot
     */
	public function withPivotType(?string $pivotType): ResourceFlowPivot {
		$this->pivotType = $pivotType;
		return $this;
	}
    /** @return string|null Key of the pivot (a resource key or its prefix, or a process key or its prefix) */
	public function getKey(): ?string {
		return $this->key;
	}
    /** @param string|null $key Key of the pivot (a resource key or its prefix, or a process key or its prefix) */
	public function setKey(?string $key) {
		$this->key = $key;
	}
    /**
     * @param string|null $key Key of the pivot (a resource key or its prefix, or a process key or its prefix)
     * @return ResourceFlowPivot
     */
	public function withKey(?string $key): ResourceFlowPivot {
		$this->key = $key;
		return $this;
	}
    /** @return int|null Number of transactions that moved the pivot in the period */
	public function getUnits(): ?int {
		return $this->units;
	}
    /** @param int|null $units Number of transactions that moved the pivot in the period */
	public function setUnits(?int $units) {
		$this->units = $units;
	}
    /**
     * @param int|null $units Number of transactions that moved the pivot in the period
     * @return ResourceFlowPivot
     */
	public function withUnits(?int $units): ResourceFlowPivot {
		$this->units = $units;
		return $this;
	}

    public static function fromJson(?array $data): ?ResourceFlowPivot {
        if ($data === null) {
            return null;
        }
        return (new ResourceFlowPivot())
            ->withPivotType(array_key_exists('pivotType', $data) && $data['pivotType'] !== null ? $data['pivotType'] : null)
            ->withKey(array_key_exists('key', $data) && $data['key'] !== null ? $data['key'] : null)
            ->withUnits(array_key_exists('units', $data) && $data['units'] !== null ? $data['units'] : null);
    }

    public function toJson(): array {
        return array(
            "pivotType" => $this->getPivotType(),
            "key" => $this->getKey(),
            "units" => $this->getUnits(),
        );
    }
}