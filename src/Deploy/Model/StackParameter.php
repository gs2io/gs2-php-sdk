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

namespace Gs2\Deploy\Model;

use Gs2\Core\Model\IModel;


/**
 * Value for a template parameter
 *
 * @see https://docs.gs2.io/api_reference/deploy/sdk/#stackparameter
 */
class StackParameter implements IModel {
	/**
     * @var string Parameter name
	 */
	private $name;
	/**
     * @var string Value
	 */
	private $value;
	/**
     * @var bool Use the previous value
	 */
	private $usePreviousValue;
    /** @return string|null Parameter name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Parameter name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Parameter name
     * @return StackParameter
     */
	public function withName(?string $name): StackParameter {
		$this->name = $name;
		return $this;
	}
    /** @return string|null Value */
	public function getValue(): ?string {
		return $this->value;
	}
    /** @param string|null $value Value */
	public function setValue(?string $value) {
		$this->value = $value;
	}
    /**
     * @param string|null $value Value
     * @return StackParameter
     */
	public function withValue(?string $value): StackParameter {
		$this->value = $value;
		return $this;
	}
    /** @return bool|null Use the previous value */
	public function getUsePreviousValue(): ?bool {
		return $this->usePreviousValue;
	}
    /** @param bool|null $usePreviousValue Use the previous value */
	public function setUsePreviousValue(?bool $usePreviousValue) {
		$this->usePreviousValue = $usePreviousValue;
	}
    /**
     * @param bool|null $usePreviousValue Use the previous value
     * @return StackParameter
     */
	public function withUsePreviousValue(?bool $usePreviousValue): StackParameter {
		$this->usePreviousValue = $usePreviousValue;
		return $this;
	}

    public static function fromJson(?array $data): ?StackParameter {
        if ($data === null) {
            return null;
        }
        return (new StackParameter())
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withValue(array_key_exists('value', $data) && $data['value'] !== null ? $data['value'] : null)
            ->withUsePreviousValue(array_key_exists('usePreviousValue', $data) ? $data['usePreviousValue'] : null);
    }

    public function toJson(): array {
        return array(
            "name" => $this->getName(),
            "value" => $this->getValue(),
            "usePreviousValue" => $this->getUsePreviousValue(),
        );
    }
}