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
 * Resource Flow Link
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#resourceflowlink
 */
class ResourceFlowLink implements IModel {
	/**
     * @var int Index of the source node in nodes
	 */
	private $source;
	/**
     * @var int Index of the target node in nodes
	 */
	private $target;
	/**
     * @var float Width of the band, in the unit of the pivot
	 */
	private $value;
	/**
     * @var int Number of transactions in the band (0 for the balance)
	 */
	private $units;
	/**
     * @var float Amount of the resource at the end of the band other than the pivot, in its own unit, before the split
	 */
	private $amount;
    /** @return int|null Index of the source node in nodes */
	public function getSource(): ?int {
		return $this->source;
	}
    /** @param int|null $source Index of the source node in nodes */
	public function setSource(?int $source) {
		$this->source = $source;
	}
    /**
     * @param int|null $source Index of the source node in nodes
     * @return ResourceFlowLink
     */
	public function withSource(?int $source): ResourceFlowLink {
		$this->source = $source;
		return $this;
	}
    /** @return int|null Index of the target node in nodes */
	public function getTarget(): ?int {
		return $this->target;
	}
    /** @param int|null $target Index of the target node in nodes */
	public function setTarget(?int $target) {
		$this->target = $target;
	}
    /**
     * @param int|null $target Index of the target node in nodes
     * @return ResourceFlowLink
     */
	public function withTarget(?int $target): ResourceFlowLink {
		$this->target = $target;
		return $this;
	}
    /** @return float|null Width of the band, in the unit of the pivot */
	public function getValue(): ?float {
		return $this->value;
	}
    /** @param float|null $value Width of the band, in the unit of the pivot */
	public function setValue(?float $value) {
		$this->value = $value;
	}
    /**
     * @param float|null $value Width of the band, in the unit of the pivot
     * @return ResourceFlowLink
     */
	public function withValue(?float $value): ResourceFlowLink {
		$this->value = $value;
		return $this;
	}
    /** @return int|null Number of transactions in the band (0 for the balance) */
	public function getUnits(): ?int {
		return $this->units;
	}
    /** @param int|null $units Number of transactions in the band (0 for the balance) */
	public function setUnits(?int $units) {
		$this->units = $units;
	}
    /**
     * @param int|null $units Number of transactions in the band (0 for the balance)
     * @return ResourceFlowLink
     */
	public function withUnits(?int $units): ResourceFlowLink {
		$this->units = $units;
		return $this;
	}
    /** @return float|null Amount of the resource at the end of the band other than the pivot, in its own unit, before the split */
	public function getAmount(): ?float {
		return $this->amount;
	}
    /** @param float|null $amount Amount of the resource at the end of the band other than the pivot, in its own unit, before the split */
	public function setAmount(?float $amount) {
		$this->amount = $amount;
	}
    /**
     * @param float|null $amount Amount of the resource at the end of the band other than the pivot, in its own unit, before the split
     * @return ResourceFlowLink
     */
	public function withAmount(?float $amount): ResourceFlowLink {
		$this->amount = $amount;
		return $this;
	}

    public static function fromJson(?array $data): ?ResourceFlowLink {
        if ($data === null) {
            return null;
        }
        return (new ResourceFlowLink())
            ->withSource(array_key_exists('source', $data) && $data['source'] !== null ? $data['source'] : null)
            ->withTarget(array_key_exists('target', $data) && $data['target'] !== null ? $data['target'] : null)
            ->withValue(array_key_exists('value', $data) && $data['value'] !== null ? $data['value'] : null)
            ->withUnits(array_key_exists('units', $data) && $data['units'] !== null ? $data['units'] : null)
            ->withAmount(array_key_exists('amount', $data) && $data['amount'] !== null ? $data['amount'] : null);
    }

    public function toJson(): array {
        return array(
            "source" => $this->getSource(),
            "target" => $this->getTarget(),
            "value" => $this->getValue(),
            "units" => $this->getUnits(),
            "amount" => $this->getAmount(),
        );
    }
}